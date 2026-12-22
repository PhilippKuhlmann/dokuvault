<?php

namespace App\Support;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

/**
 * Which customers a staff user may see, by team.
 *
 * A customer without a team is open to every staff user - as before teams
 * existed. A customer with one or more teams (customer_team) is visible to
 * the members of those teams only; for everyone else it does not exist.
 * That holds for admins as well: whoever runs the installation for the
 * customers may still keep their own company to themselves.
 *
 * Not touched: customer logins (users.customer_id), whom OwnCustomerScope
 * keeps inside their own customer anyway, and calls without a user - agents,
 * queue, console. Whatever those hand on to a person (expiry mails) has to
 * ask canSee() for that person itself.
 *
 * The hidden customers are a subquery, not a list read once: a team
 * changed in the middle of a request (or a test) counts at once, and the
 * tables are small.
 */
class CustomerAccess
{
    public const FULL = 'full';

    public const READ = 'read';

    public const READ_NO_SECRETS = 'read_no_secrets';

    /** Strongest first - with two teams on one customer the higher level counts. */
    public const LEVELS = [self::FULL, self::READ, self::READ_NO_SECRETS];

    /** As the choice on the customer names it - literal __() calls, so the translation test finds them. */
    public static function label(string $level): string
    {
        return match ($level) {
            self::READ => __('Lesen'),
            self::READ_NO_SECRETS => __('Lesen ohne Kennwörter'),
            default => __('Vollzugriff'),
        };
    }

    /**
     * The ids of the customers the user may not see, as a subquery for
     * whereNotIn - or null when nothing is hidden for them.
     */
    public static function hiddenIdsQuery(?User $user): ?Builder
    {
        if (! $user || $user->customer_id) {
            return null;
        }

        $own = DB::table('customer_team as mine')
            ->join('team_user', 'team_user.team_id', '=', 'mine.team_id')
            ->where('team_user.user_id', $user->getKey())
            ->select('mine.customer_id');

        return DB::table('customer_team as assigned')
            ->select('assigned.customer_id')
            ->whereNotIn('assigned.customer_id', $own);
    }

    /**
     * Leaves out the rows of hidden customers - for queries no global scope
     * reaches: the activity log, the users, raw statistics. Rows without a
     * customer stay. Works on Eloquent and query builders alike.
     *
     * @template T of \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Query\Builder|\Illuminate\Database\Eloquent\Relations\Relation
     *
     * @param  T  $query
     * @return T
     */
    public static function exceptHidden($query, string $column = 'customer_id', ?User $user = null)
    {
        $hidden = self::hiddenIdsQuery($user ?? auth()->user());

        if ($hidden) {
            $query->where(fn ($inner) => $inner->whereNull($column)->orWhereNotIn($column, $hidden));
        }

        return $query;
    }

    /** @return list<int> */
    public static function hiddenIds(?User $user): array
    {
        $query = self::hiddenIdsQuery($user);

        return $query ? $query->distinct()->pluck('customer_id')->map(fn ($id) => (int) $id)->all() : [];
    }

    public static function canSee(?User $user, int $customerId): bool
    {
        $query = self::hiddenIdsQuery($user);

        return ! $query || ! $query->where('assigned.customer_id', $customerId)->exists();
    }

    /*
     * The levels (piece 2). The role says what someone may do at all; the
     * level of their team on a customer may only take something away:
     *
     *   full             - what the role allows
     *   read             - see and reveal passwords, nothing created,
     *                      changed or deleted
     *   read_no_secrets  - see, but no password, key or PIN in plaintext
     *
     * With two teams on one customer the higher level counts. A customer
     * without a team, a customer login and a call without a user: full -
     * there the role alone decides, as before.
     */

    /**
     * The user's level on the customer, or null when it is hidden from them.
     *
     * An archived customer is read by everyone and written by nobody: the
     * level is capped at "read" there, whatever the team says - and with it
     * every pencil, "new" and delete vanishes and the model guard refuses
     * the write (OwnedByCustomer). Calls without a user (agents, queue,
     * console) are not capped; the agent API refuses archived customers
     * itself.
     */
    public static function levelFor(?User $user, ?int $customerId): ?string
    {
        $level = self::teamLevelFor($user, $customerId);

        if ($user && $customerId && $level === self::FULL && self::isArchived($customerId)) {
            return self::READ;
        }

        return $level;
    }

    /**
     * The level the teams give, without the cap of the archive - for the
     * customer itself: archiving, restoring, deleting. Those are writes on
     * the customer, not on its data, and an archived customer must be
     * restorable.
     */
    public static function teamLevelFor(?User $user, ?int $customerId): ?string
    {
        if (! $user || $user->customer_id || ! $customerId || ! self::anyAssigned()) {
            return self::FULL;
        }

        // Asked for every @can on a page - once per request and customer.
        // A new request (and so every test call) starts empty; a change of
        // teams within one request calls flush().
        $key = $user->getKey().':'.$customerId;

        if (! array_key_exists($key, request()->attributes->get('customer_access.levels', []))) {
            self::primeLevels($user, [$customerId]);
        }

        return request()->attributes->get('customer_access.levels')[$key];
    }

    /**
     * levelFor for many customers at once - one query instead of one per
     * customer, for a list that asks for each of its rows (Admin -> Benutzer).
     *
     * @param  iterable<int>  $customerIds
     */
    public static function primeLevels(User $user, iterable $customerIds): void
    {
        $cache = request()->attributes->get('customer_access.levels', []);
        $missing = collect($customerIds)->map(fn ($id) => (int) $id)->unique()
            ->reject(fn ($id) => array_key_exists($user->getKey().':'.$id, $cache))
            ->values()->all();

        if ($missing === []) {
            return;
        }

        $rows = DB::table('customer_team')
            ->leftJoin('team_user', fn ($join) => $join->on('team_user.team_id', '=', 'customer_team.team_id')
                ->where('team_user.user_id', $user->getKey()))
            ->whereIn('customer_team.customer_id', $missing)
            ->get(['customer_team.customer_id', 'customer_team.level', 'team_user.user_id'])
            ->groupBy('customer_id');

        foreach ($missing as $customerId) {
            $forCustomer = $rows->get($customerId, collect());
            $mine = $forCustomer->whereNotNull('user_id')->pluck('level')->all();

            $cache[$user->getKey().':'.$customerId] = match (true) {
                $forCustomer->isEmpty() => self::FULL,
                $mine === [] => null,
                default => self::highest($mine),
            };
        }

        request()->attributes->set('customer_access.levels', $cache);
    }

    /**
     * The customers a user reaches through a team, with their best level
     * there - customer id => level. Once per request; primeTeamLevels
     * fetches a whole page of users in one query.
     *
     * @return array<int, string>
     */
    public static function teamLevels(User $user): array
    {
        self::primeTeamLevels([$user->getKey()]);

        return request()->attributes->get('customer_access.team_levels')[$user->getKey()];
    }

    /** @param  iterable<int>  $userIds */
    public static function primeTeamLevels(iterable $userIds): void
    {
        $cache = request()->attributes->get('customer_access.team_levels', []);
        $missing = collect($userIds)->map(fn ($id) => (int) $id)->unique()
            ->reject(fn ($id) => array_key_exists($id, $cache))
            ->values()->all();

        if ($missing === []) {
            return;
        }

        $rows = DB::table('customer_team')
            ->join('team_user', 'team_user.team_id', '=', 'customer_team.team_id')
            ->whereIn('team_user.user_id', $missing)
            ->get(['team_user.user_id', 'customer_team.customer_id', 'customer_team.level']);

        foreach ($missing as $userId) {
            $cache[$userId] = $rows->where('user_id', $userId)->groupBy('customer_id')
                ->map(fn ($forCustomer) => self::highest($forCustomer->pluck('level')->all()))
                ->all();
        }

        request()->attributes->set('customer_access.team_levels', $cache);
    }

    /** With two teams on one customer the higher level counts. */
    private static function highest(array $levels): string
    {
        return collect(self::LEVELS)->first(fn ($level) => in_array($level, $levels, true)) ?? self::READ_NO_SECRETS;
    }

    /**
     * Whether any customer has a team at all - once per request. Most
     * installations have none: then every level is full without asking per
     * field or per card (the lists count their queries).
     */
    public static function anyAssigned(): bool
    {
        $known = request()->attributes->get('customer_access.any');

        if ($known === null) {
            $known = DB::table('customer_team')->exists();
            request()->attributes->set('customer_access.any', $known);
        }

        return $known;
    }

    public static function canWrite(?User $user, ?int $customerId): bool
    {
        return self::levelFor($user, $customerId) === self::FULL;
    }

    /** Full access through the teams, archived or not - see teamLevelFor(). */
    public static function canManageCustomer(?User $user, ?int $customerId): bool
    {
        return self::teamLevelFor($user, $customerId) === self::FULL;
    }

    /*
     * Archived and deleted customers.
     *
     * Both are gone from every list for a signed-in user: the customer from
     * VisibleCustomerScope (deleted ones through SoftDeletes), its rows from
     * OwnCustomerScope - the EOL list, the backups of all customers, the
     * search and the dashboard count without them, without each of them
     * having to know. An archived customer stays readable on its own pages:
     * the customer the request works on (currentCustomerId) is let through.
     */

    public static function isArchived(int $customerId): bool
    {
        return in_array($customerId, self::inactive()['archived'], true);
    }

    /**
     * Customers whose rows are left out of lists right now: every deleted
     * one, every archived one but the current.
     *
     * @return list<int>
     */
    public static function excludedFromLists(): array
    {
        $inactive = self::inactive();
        $current = self::currentCustomerId();

        return array_values(array_merge(
            $inactive['deleted'],
            array_filter($inactive['archived'], fn ($id) => $id !== $current),
        ));
    }

    /**
     * Leaves out the rows of archived and deleted customers. For the console:
     * nobody is signed in there, so no global scope does it (ADR-0011).
     *
     * @template T
     *
     * @param  T  $query
     * @return T
     */
    public static function exceptInactive($query, string $column = 'customer_id')
    {
        return $query->whereNotIn($column, DB::table('customers')->select('id')
            ->where(fn ($q) => $q->whereNotNull('archived_at')->orWhereNotNull('deleted_at')));
    }

    /**
     * Archived customers but the current - for VisibleCustomerScope. Deleted
     * ones need no list there: SoftDeletes leaves them out already, and
     * withTrashed() has to find them (Admin › Kunden › Gelöscht, the trash).
     *
     * @return list<int>
     */
    public static function archivedExceptCurrent(): array
    {
        $current = self::currentCustomerId();

        return array_values(array_filter(self::inactive()['archived'], fn ($id) => $id !== $current));
    }

    /**
     * Archived and deleted customer ids, once per request - a
     * handful of rows, and most installations have none.
     *
     * @return array{archived: list<int>, deleted: list<int>}
     */
    private static function inactive(): array
    {
        $known = request()->attributes->get('customer_access.inactive');

        if ($known === null) {
            $rows = DB::table('customers')
                ->where(fn ($q) => $q->whereNotNull('archived_at')->orWhereNotNull('deleted_at'))
                ->get(['id', 'archived_at', 'deleted_at']);

            $known = [
                'archived' => $rows->whereNull('deleted_at')->whereNotNull('archived_at')->pluck('id')->map(fn ($id) => (int) $id)->values()->all(),
                'deleted' => $rows->whereNotNull('deleted_at')->pluck('id')->map(fn ($id) => (int) $id)->values()->all(),
            ];
            request()->attributes->set('customer_access.inactive', $known);
        }

        return $known;
    }

    /**
     * Stops a write of the signed-in user on a customer where their teams
     * only read - a 403, whatever path the write came by.
     */
    public static function assertWritable(?int $customerId): void
    {
        if ($customerId && ! self::canWrite(auth()->user(), $customerId)) {
            throw new AuthorizationException(__('Bei diesem Kunden hast du nur Lesezugriff.'));
        }
    }

    public static function canRevealSecrets(?User $user, ?int $customerId): bool
    {
        return in_array(self::levelFor($user, $customerId), [self::FULL, self::READ], true);
    }

    /**
     * The customer the request works on: the {customer} of the route, or the
     * one a Livewire component announced (ScopedToCustomer) - /livewire/update
     * has no customer in its route.
     */
    public static function currentCustomerId(): ?int
    {
        $route = request()->route('customer');

        if ($route instanceof Customer) {
            return (int) $route->getKey();
        }

        $announced = request()->attributes->get('customer_access.current');

        return $announced ? (int) $announced : null;
    }

    public static function announce(int $customerId): void
    {
        request()->attributes->set('customer_access.current', $customerId);
    }

    /** After a change of teams or levels within the same request. */
    public static function flush(): void
    {
        request()->attributes->remove('customer_access.levels');
        request()->attributes->remove('customer_access.team_levels');
        request()->attributes->remove('customer_access.any');
        request()->attributes->remove('customer_access.inactive');
    }

    /** Abilities that write: the four per kind end in _create, _update, _delete. */
    public static function writes(string $ability): bool
    {
        return (bool) preg_match('/_(create|update|delete)$/', $ability)
            || in_array($ability, self::WRITING_ABILITIES, true);
    }

    /** Writing abilities outside the scheme "kind_action". */
    private const WRITING_ABILITIES = ['agent_manage', 'checklist_manage', 'checklist_request', 'checklist_approve'];
}
