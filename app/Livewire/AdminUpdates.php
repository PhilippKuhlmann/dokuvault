<?php

namespace App\Livewire;

use App\Livewire\Concerns\AdminArea;
use App\Livewire\Concerns\LockedInDemo;
use App\Models\Setting;
use App\Support\Changelog;
use App\Support\Updates;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rule;
use Livewire\Component;

/**
 * Admin -> Einstellungen -> Aktualisierung: whether and when new versions
 * are installed, and how the last one went (ADR-0020).
 *
 * Admin role only (isAdmin), not admin_setting: this decides which program
 * runs on the server.
 */
class AdminUpdates extends Component
{
    use AdminArea;
    use LockedInDemo;

    public string $mode = '';

    public string $time = '';

    public string $mail = '';

    protected function adminPermission(): string
    {
        return 'isAdmin';
    }

    public function mount(): void
    {
        $this->mode = Updates::mode();
        $this->time = Updates::time();
        $this->mail = Updates::mail();
    }

    public function save(): void
    {
        $this->validate([
            'mode' => ['required', Rule::in(array_keys(Updates::MODES))],
            'time' => ['required', 'regex:/^([01]\d|2[0-3]):[0-5]\d$/'],
            'mail' => ['nullable', 'email', 'max:255'],
        ], [], ['mode' => __('Neue Versionen'), 'time' => __('Uhrzeit'), 'mail' => __('Benachrichtigung an')]);

        Setting::write(Updates::MODE, $this->mode);
        Setting::write(Updates::TIME, $this->time);
        Setting::write(Updates::MAIL, $this->mail);

        $this->dispatch('notice', text: __('Gespeichert.'));
    }

    public function check(): void
    {
        Updates::check();
    }

    /** Only notes the wish - update.sh picks it up within a minute. */
    public function install(): void
    {
        abort_unless(Updates::available() && Updates::canInstall() && Updates::runnerSeen(), 409);

        Updates::request();
        $this->dispatch('notice', text: __('Das Update startet innerhalb einer Minute.'));
    }

    public function render(): View
    {
        return view('livewire.admin-updates', [
            'current' => Changelog::version(),
            'latest' => Updates::latest(),
            'available' => Updates::available(),
            'last' => Updates::last(),
            'requested' => Updates::requested(),
            'canInstall' => Updates::canInstall(),
            'runnerSeen' => Updates::runnerSeen(),
        ])->layout('layouts.admin.app');
    }
}
