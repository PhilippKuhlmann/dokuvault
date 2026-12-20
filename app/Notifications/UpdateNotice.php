<?php

namespace App\Notifications;

use App\Models\Setting;
use App\Support\Changelog;
use App\Support\Updates;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** A new version of DokuVault is there - or installing it failed. */
class UpdateNotice extends Notification
{
    /** @param  string|null  $result  key of Updates::RESULTS, null for "available" */
    public function __construct(public string $version, public ?string $result = null) {}

    /** @return array<int, string> */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $values = ['anwendung' => Setting::appName(), 'version' => $this->version, 'alt' => Changelog::version()];
        $mail = new MailMessage;

        if ($this->result === null) {
            $mail->subject(__(':anwendung: Version :version ist da', $values))
                ->line(__('Version :version kann installiert werden. Installiert ist :alt.', $values));
        } else {
            $mail->error()->subject(__(':anwendung: Update auf :version fehlgeschlagen', $values))
                ->line(__(Updates::RESULTS[$this->result] ?? Updates::RESULTS['broken']))
                ->line(__('Diese Version wird nicht von selbst noch einmal versucht. Auf der Seite „Aktualisierung“ steht das Protokoll.'));
        }

        return $mail->action(__('Aktualisierung öffnen'), route('admin.updates'));
    }
}
