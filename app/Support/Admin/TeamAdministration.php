<?php

namespace App\Support\Admin;

use App\Models\Team;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Admin -> Teams: groups of staff users that customers are assigned to
 * (App\Support\CustomerAccess).
 *
 * Only a member may change a team. Otherwise whoever holds admin_team could
 * put themselves into the team of the boss and see the customers it keeps
 * apart - the very thing teams are for. Whoever creates a team is in it.
 * Every change of the members is logged.
 */
class TeamAdministration
{
    public function __construct(private readonly User $actor) {}

    public static function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
            'members' => ['array'],
            'members.*' => ['integer', Rule::exists('users', 'id')->whereNull('customer_id')],
        ];
    }

    /** Staff users only: a customer login is kept to its customer anyway. */
    public static function staff(): Collection
    {
        return User::whereNull('customer_id')->whereNull('deactivated_at')->with('role:id,name')->orderBy('name')->get(['id', 'name', 'username', 'role_id']);
    }

    public function authorizeMember(Team $team): void
    {
        abort_unless($team->hasMember($this->actor), 403, __('Nur Mitglieder dürfen ein Team ändern.'));
    }

    /** @param  list<int>  $members */
    public function create(string $name, ?string $description, array $members): Team
    {
        return DB::transaction(function () use ($name, $description, $members) {
            $team = Team::create(['name' => $name, 'description' => $description]);
            // The creator is always in it - a team nobody may change is lost.
            $members = collect($members)->push($this->actor->id)->unique()->values()->all();
            $team->members()->sync($members);
            $this->logMembers($team, [], $members);

            return $team;
        });
    }

    /** @param  list<int>  $members */
    public function update(Team $team, string $name, ?string $description, array $members): void
    {
        $this->authorizeMember($team);

        if ($members === []) {
            throw ValidationException::withMessages(['members' => __('Ein Team braucht mindestens ein Mitglied – sonst kann es niemand mehr ändern.')]);
        }

        // The demo: a documented account stays in its team - taken out, it
        // would lose that team's customers for every visitor until the reset.
        if (config('app.demo')) {
            $staying = array_map('intval', $members);
            $leaving = $team->members()->whereIn('username', config('custom.demo_protected_users', []))
                ->pluck('users.id')->reject(fn ($id) => in_array((int) $id, $staying, true));

            if ($leaving->isNotEmpty()) {
                throw ValidationException::withMessages(['members' => __('Die Demo-Zugänge bleiben in ihren Teams. Weitere Mitglieder lassen sich trotzdem ändern.')]);
            }
        }

        DB::transaction(function () use ($team, $name, $description, $members) {
            $before = $team->members()->pluck('users.id')->all();
            $team->update(['name' => $name, 'description' => $description]);
            $team->members()->sync($members);
            $this->logMembers($team, $before, $members);
        });
    }

    public function delete(Team $team): void
    {
        $this->authorizeMember($team);

        // Its customers would be open to everyone the moment it is gone.
        if (DB::table('customer_team')->where('team_id', $team->id)->exists()) {
            throw ValidationException::withMessages(['team' => __('Dem Team sind noch Kunden zugewiesen. Erst dort das Team entfernen, dann löschen.')]);
        }

        $team->delete();
    }

    /** Who came, who went - in the log of the team, by name. */
    private function logMembers(Team $team, array $before, array $after): void
    {
        if (collect($before)->sort()->values()->all() === collect($after)->sort()->values()->all()) {
            return;
        }

        $names = fn (array $ids) => User::whereIn('id', $ids)->orderBy('name')->pluck('name')->join(', ') ?: '—';

        activity()
            ->event('members_changed')
            ->performedOn($team)
            ->causedBy($this->actor)
            ->withProperties([
                'objekt' => $team->name,
                'old' => [__('Mitglieder') => $names($before)],
                'attributes' => [__('Mitglieder') => $names($after)],
            ])
            ->log('Team-Mitglieder geändert');
    }
}
