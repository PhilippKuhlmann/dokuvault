<?php

namespace App\Http\Controllers\API\Mobile;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\MobileLoginRequest;
use App\Models\User;
use App\Support\TwoFactorCheck;
use Illuminate\Auth\Events\Login;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

/**
 * Anmelden und Abmelden aus der iOS-App.
 *
 * Die App hat keine Sitzung. Zwischen Kennwort und Einmalcode merkt sie sich
 * deshalb einen "Vorgang": wer sich anmelden will und bis wann - verschluesselt
 * mit dem Schluessel der Installation, damit niemand eine fremde Nummer
 * hineinschreibt. Bis der Code stimmt, gibt es kein Token.
 */
class LoginController extends Controller
{
    public function __construct(private TwoFactorCheck $pruefung) {}

    public function login(MobileLoginRequest $request): JsonResponse
    {
        $nutzer = $request->checkUser();
        $geraet = (string) $request->input('device');

        // Im Browser kaeme er nur bis zum Profil, um die zweite Stufe
        // einzurichten. Die App kann das nicht - also gar nicht erst hinein.
        if ($nutzer->mustEnrollTwoFactor()) {
            return response()->json([
                'message' => __('Ihr Administrator verlangt die zweite Stufe. Richten Sie sie zuerst im Browser in Ihrem Profil ein.'),
            ], 403);
        }

        // The passkey is the second factor in the browser; the app has no
        // passkey sign-in and the password alone does not suffice.
        if ($nutzer->passwordAloneRefused()) {
            return response()->json([
                'message' => __('Ihr Administrator verlangt die zweite Stufe. Für die App richten Sie zusätzlich im Browser in Ihrem Profil einen Einmalcode ein.'),
            ], 403);
        }

        if ($nutzer->hasTwoFactor()) {
            return response()->json([
                'two_factor' => true,
                'challenge' => Crypt::encryptString(json_encode([
                    // Purpose: the key encrypts other values too; a ciphertext
                    // from elsewhere must not pass as a login step.
                    'zweck' => 'mobil-anmeldung',
                    'id' => $nutzer->id,
                    'bis' => now()->addMinutes(config('custom.mobil.zweite_stufe_minuten'))->timestamp,
                    'device' => $geraet,
                ])),
            ]);
        }

        return $this->tokenAusgeben($nutzer, $geraet);
    }

    public function zweiteStufe(Request $request): JsonResponse
    {
        $request->validate([
            'challenge' => ['required', 'string'],
            'code' => ['required', 'string', 'max:64'],
        ]);

        $vorgang = $this->vorgang($request->input('challenge'));
        $nutzer = User::find($vorgang['id']);

        if (! $nutzer || ! $nutzer->hasTwoFactor()) {
            throw $this->abgelaufen();
        }

        // Vor der Codepruefung, wie im Browser: Sonst ist ein
        // Wiederherstellungscode schon verbraucht, wenn die Sperre auffaellt.
        if ($nutzer->isBlocked()) {
            throw ValidationException::withMessages([
                'code' => __('Dieser Zugang ist deaktiviert. Wenden Sie sich an Ihre Administration.'),
            ]);
        }

        $this->pruefung->check($nutzer, (string) $request->input('code'), $request->ip());

        // Ein Vorgang gibt genau ein Token. Ohne das liesse sich mit einem
        // mitgelesenen Vorgang und dem naechsten Code ein zweites holen.
        $verbraucht = 'mobil-vorgang:'.hash('sha256', $request->input('challenge'));

        if (! Cache::add($verbraucht, true, now()->addMinutes(config('custom.mobil.zweite_stufe_minuten') + 1))) {
            throw $this->abgelaufen();
        }

        return $this->tokenAusgeben($nutzer, (string) $vorgang['device']);
    }

    /** Nur dieses Token - die anderen Geraete bleiben angemeldet. */
    public function abmelden(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(null, 204);
    }

    public function ich(Request $request): JsonResponse
    {
        return response()->json($this->nutzerDaten($request->user()));
    }

    private function tokenAusgeben(User $nutzer, string $geraet): JsonResponse
    {
        $ablauf = now()->addDays(config('custom.mobil.token_tage'));

        $token = $nutzer->createToken(trim('App '.$geraet), ['mobil'], $ablauf);

        // The same event as in the browser: "Angemeldet" into the log and
        // "last signed in" on the user, see LogLogin.
        event(new Login('sanctum', $nutzer, false));

        return response()->json([
            'token' => $token->plainTextToken,
            'expires_at' => $ablauf->toIso8601String(),
            'user' => $this->nutzerDaten($nutzer),
        ]);
    }

    private function nutzerDaten(User $nutzer): array
    {
        $nutzer->loadMissing('customer');

        return [
            'name' => $nutzer->name,
            'username' => $nutzer->username,
            'customer' => $nutzer->customer
                ? ['slug' => $nutzer->customer->slug, 'name' => $nutzer->customer->name]
                : null,
            'rights' => [
                'passwords' => Gate::forUser($nutzer)->allows('logingeneral_viewAny'),
                'ssh_keys' => Gate::forUser($nutzer)->allows('sshkey_viewAny'),
                // Damit die App den Weg in den Papierkorb gar nicht erst
                // anbietet, wo er in eine 403 fuehrt.
                'trash' => Gate::forUser($nutzer)->allows('see_hidden'),
                // Dasselbe fuer die Checklisten: Jedes der drei Rechte
                // genuegt, um sie zu sehen (ChecklistController::VIEW_RIGHTS).
                'checklists' => Gate::forUser($nutzer)->allows('checklist_viewAny'),
                'agents' => Gate::forUser($nutzer)->allows('agent_manage'),
                'pdf' => Gate::forUser($nutzer)->allows('create_pdf'),
                // Der Assistent braucht wenigstens ein Anlege-Recht aus
                // seinen Schritten - sonst gibt es darin nichts zu tun.
                'wizard' => collect(config('custom.wizard_steps'))
                    ->contains(fn (array $schritt) => Gate::forUser($nutzer)->allows($schritt['permission'])),
            ],
        ];
    }

    /** @return array{id: int, bis: int, device: string} */
    private function vorgang(string $verschluesselt): array
    {
        try {
            $vorgang = json_decode(Crypt::decryptString($verschluesselt), true);
        } catch (DecryptException) {
            throw $this->abgelaufen();
        }

        if (! is_array($vorgang) || ($vorgang['zweck'] ?? null) !== 'mobil-anmeldung' || ! isset($vorgang['id'], $vorgang['bis']) || $vorgang['bis'] < now()->timestamp) {
            throw $this->abgelaufen();
        }

        return $vorgang + ['device' => ''];
    }

    private function abgelaufen(): ValidationException
    {
        return ValidationException::withMessages([
            'challenge' => __('Die Anmeldung ist abgelaufen. Bitte noch einmal mit Benutzername und Kennwort beginnen.'),
        ]);
    }
}
