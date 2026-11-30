<?php

namespace App\Support;

use App\Models\Customer;
use App\Models\Team;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

/**
 * Assigns teams to a customer (Admin -> Kunden, section "Zugriff").
 *
 * Whoever saves must keep the customer for themselves: with teams chosen,
 * at least one of them has to be theirs. Otherwise one click would make the
 * customer vanish for the very person who just set it up - and only another
 * member could bring it back.
 *
 * Each team gets a level (CustomerAccess::LEVELS). Not sent: an existing
 * assignment keeps its level, a new one starts with full access. The change
 * is logged on the customer, with the levels.
 */
class CustomerTeams
{
    /**
     * From a form or the API: without "Teams verwalten" the section is shown
     * read-only and sends nothing - then the access stays as it is. Sent
     * anyway (an API call), it is refused rather than silently dropped.
     */
    public static function fromRequest(Customer $customer, Request $request): void
    {
        if (! $request->user()->can('admin_team')) {
            abort_if($request->hasAny(['teams', 'levels', 'access']), 403, __('Den Zugriff ändern darf nur, wer Teams verwalten darf.'));

            return;
        }

        // The form sends access[team] = none | level; the API teams[] and
        // levels[team].
        if ($request->has('access')) {
            $assigned = array_filter((array) $request->input('access'), fn ($level) => $level !== 'none');
            self::sync($customer, array_keys($assigned), $request->user(), $assigned);

            return;
        }

        self::sync($customer, $request->input('teams', []), $request->user(), $request->input('levels', []));
    }

    /**
     * @param  list<int>  $teamIds
     * @param  array<int|string, string>  $levels  team id => level; missing: kept, or full for a new one
     */
    public static function sync(Customer $customer, array $teamIds, User $editor, array $levels = []): void
    {
        // Only with "Teams verwalten": with "Kunden verwalten" alone a
        // technician could give an open customer to their own team - and
        // from then on nobody else saw it, the boss included - or drop the
        // boss's team. Decided 23.11.2026.
        if (! Gate::forUser($editor)->allows('admin_team')) {
            throw new AuthorizationException(__('Den Zugriff ändern darf nur, wer Teams verwalten darf.'));
        }

        // Only with full access may the access be changed: a member who may
        // only read would otherwise lift their own team to full.
        CustomerAccess::assertWritable($customer->id);

        $teamIds = array_values(array_unique(array_map('intval', $teamIds)));
        $existing = $customer->teams()->get()->mapWithKeys(fn ($team) => [(int) $team->id => $team->pivot->level])->all();

        $chosen = collect($teamIds)->mapWithKeys(function ($id) use ($levels, $existing) {
            $level = $levels[$id] ?? $existing[$id] ?? CustomerAccess::FULL;

            return [$id => in_array($level, CustomerAccess::LEVELS, true) ? $level : CustomerAccess::FULL];
        })->all();

        // A customer created just now took nothing from anybody.
        if (! $customer->wasRecentlyCreated) {
            self::keepDemoAccounts($existing, $chosen);
        }

        // The editor keeps full access through a team of their own - with
        // less, they could not even undo this choice.
        $mine = $editor->teams()->pluck('teams.id')->map(fn ($id) => (int) $id)->all();
        $keepsFull = collect($chosen)->contains(fn ($level, $id) => $level === CustomerAccess::FULL && in_array($id, $mine, true));

        if ($chosen !== [] && ! $keepsFull) {
            throw ValidationException::withMessages([
                'teams' => __('Danach wärst du selbst ausgesperrt. Mindestens ein Team, in dem du Mitglied bist, braucht Vollzugriff.'),
            ]);
        }

        $customer->teams()->sync(collect($chosen)->map(fn ($level) => ['level' => $level])->all());
        CustomerAccess::flush();

        ksort($existing);
        ksort($chosen);
        if ($existing === $chosen) {
            return;
        }

        $describe = fn (array $assigned) => $assigned === []
            ? __('alle Benutzer')
            : Team::whereIn('id', array_keys($assigned))->orderBy('name')->get()
                ->map(fn ($team) => $team->name.' ('.CustomerAccess::label($assigned[$team->id]).')')
                ->join(', ');

        activity()
            ->event('access_changed')
            ->performedOn($customer)
            ->causedBy($editor)
            ->withProperties([
                'objekt' => $customer->name,
                'old' => [__('Teams') => $describe($existing)],
                'attributes' => [__('Teams') => $describe($chosen)],
            ])
            ->log('Zugriff geändert');
    }

    /**
     * The demo: one shared admin for every visitor. Whoever gives a customer
     * to a team of their own, or drops a team, would hide it from the
     * documented accounts (techniker, admin) until the hourly reset - every
     * other visitor would see an empty customer. So nothing may leave those
     * accounts with less than they had; a customer created by the visitor
     * stays theirs to share.
     *
     * @param  array<int, string>  $before  team id => level
     * @param  array<int, string>  $after  team id => level
     */
    private static function keepDemoAccounts(array $before, array $after): void
    {
        if (! config('app.demo')) {
            return;
        }

        // full = 3, read = 2, read_no_secrets = 1, hidden = 0.
        $rank = fn (string $level) => count(CustomerAccess::LEVELS) - array_search($level, CustomerAccess::LEVELS, true);
        $levelIn = fn (array $assigned, array $teams) => $assigned === []
            ? $rank(CustomerAccess::FULL)
            : (collect($assigned)->only($teams)->map($rank)->max() ?? 0);

        $accounts = User::whereIn('username', config('custom.demo_protected_users', []))
            ->whereNull('customer_id')
            ->with('teams:id')
            ->get();

        foreach ($accounts as $account) {
            $teams = $account->teams->pluck('id')->map(fn ($id) => (int) $id)->all();

            if ($levelIn($after, $teams) < $levelIn($before, $teams)) {
                throw ValidationException::withMessages([
                    'teams' => __('In der Demo darf der Zugriff den Demo-Zugängen nichts wegnehmen – sonst sähen andere Besucher den Kunden nicht mehr.'),
                ]);
            }
        }
    }
}
