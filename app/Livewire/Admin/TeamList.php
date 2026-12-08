<?php

namespace App\Livewire\Admin;

use App\Livewire\Concerns\AdminArea;
use App\Models\Setting;
use App\Models\Team;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * Admin -> Teams: the list, searchable while typing. The pencil only for
 * members - only they may change a team. Of the customers only the number:
 * which ones it keeps apart is for its members to know.
 */
class TeamList extends Component
{
    use AdminArea;
    use WithPagination;

    #[Url(except: '')]
    public string $search = '';

    protected function adminPermission(): string
    {
        return 'admin_team';
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Team::withCount(['members', 'customers'])->with('members:id,name')->orderBy('name');

        if ($this->search !== '') {
            $query->whereContains(['name', 'description'], $this->search);
        }

        return view('livewire.admin.team-list', [
            'teams' => $query->paginate(Setting::adminPageSize()),
            'total' => Team::count(),
            'lastAdded' => Team::latest('created_at')->latest('id')->first(),
            'mine' => auth()->user()->teams()->pluck('teams.id')->all(),
        ])->layout('layouts.admin.app');
    }
}
