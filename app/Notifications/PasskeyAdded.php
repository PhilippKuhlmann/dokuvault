<?php

namespace App\Notifications;

use App\Models\Setting;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** Goes out after a passkey was added - so the owner notices one they did not add. */
class PasskeyAdded extends Notification
{
    public function __construct(public readonly string $name) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $app = Setting::appName();

        return (new MailMessage)
            ->subject(__('Neuer Passkey bei :anwendung', ['anwendung' => $app]))
            ->greeting(__('Hallo :name,', ['name' => preg_replace('/\s+/', ' ', trim((string) $notifiable->name))]))
            ->line(__('für Ihren Zugang zu :anwendung wurde gerade ein Passkey hinzugefügt: „:passkey“.', ['anwendung' => $app, 'passkey' => $this->name]))
            ->line(__('Waren Sie das nicht, entfernen Sie ihn in Ihrem Profil, ändern Sie Ihr Kennwort und wenden Sie sich an Ihren Administrator.'));
    }
}
