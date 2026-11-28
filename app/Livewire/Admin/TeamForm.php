<?php

namespace App\Livewire\Admin;

use App\Livewire\Concerns\AdminArea;
use App\Models\Team;
use App\Support\Admin\TeamAdministration;
use Livewire\Attributes\Locked;
use Livewire\Component;

/**
 * Admin -> Teams: create one, or change its name and members, or delete it.
 * The rules live in TeamAdministration.
 */
class TeamForm extends Component
{
    use AdminArea;

    #[Locked]
    public ?int $teamId = null;

    public string $name = '';

    public string $description = '';

    /** @var list<string> ticked user ids */
    public array $members = [];

    protected function adminPermission(): string
    {
        return 'admin_team';
    }

    public function mount(?Team $team = null): void
    {
        if (! $team?->exists) {
            // Whoever creates a team is in it - ticked from the start.
            $this->members = [(string) auth()->id()];

            return;
        }

        $this->admin()->authorizeMember($team);

        $this->teamId = $team->id;
        $this->name = $team->name;
        $this->description = (string) $team->description;
        $this->members = $team->members()->pluck('users.id')->map(fn ($id) => (string) $id)->all();
    }

    public function save()
    {
        $data = $this->validate(TeamAdministration::rules(), [], ['name' => __('Name'), 'members' => __('Mitglieder')]);
        $members = array_values(array_unique(array_map('intval', $data['members'] ?? [])));
        $description = ($data['description'] ?? '') ?: null;

        if ($this->teamId) {
            $team = $this->team();
            $this->admin()->update($team, $data['name'], $description, $members);
            session()->flash('success', __('Team „:name“ gespeichert.', ['name' => $data['name']]));
        } else {
            $team = $this->admin()->create($data['name'], $description, $members);
            session()->flash('success', __('Team „:name“ angelegt.', ['name' => $team->name]));
        }

        return $this->redirectRoute('admin.team.index');
    }

    public function delete()
    {
        $team = $this->team();
        $this->admin()->delete($team);
        session()->flash('success', __('Team „:name“ gelöscht.', ['name' => $team->name]));

        return $this->redirectRoute('admin.team.index');
    }

    private function admin(): TeamAdministration
    {
        return new TeamAdministration(auth()->user());
    }

    /** Fetched anew on every request: whoever has left the team meanwhile may no longer change it. */
    private function team(): Team
    {
        $team = Team::findOrFail($this->teamId);
        $this->admin()->authorizeMember($team);

        return $team;
    }

    public function render()
    {
        return view('livewire.admin.team-form', [
            'team' => $this->teamId ? Team::with('customers:id,name')->findOrFail($this->teamId) : null,
            'staff' => TeamAdministration::staff(),
        ])->layout('layouts.admin.app');
    }
}
