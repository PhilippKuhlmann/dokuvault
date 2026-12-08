/*
 * Passkeys: signing in on the sign-in page, adding one in the profile
 * (docs/adr/0016). The browser part of WebAuthn comes from
 * @simplewebauthn/browser; the server checks everything that matters.
 *
 * Texts come in from the view as arguments (translated there), the
 * addresses as well - nothing here knows a route.
 */
import { browserSupportsWebAuthn, startAuthentication, startRegistration } from '@simplewebauthn/browser';

// POST as JSON with the CSRF token. Refused: throws with the first message
// of the answer and the field it belongs to.
async function post(url, body = {}) {
    const response = await fetch(url, {
        method: 'POST',
        credentials: 'same-origin',
        headers: {
            'Content-Type': 'application/json',
            Accept: 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content ?? '',
        },
        body: JSON.stringify(body),
    });

    const data = await response.json().catch(() => ({}));

    if (! response.ok) {
        const field = data.errors ? Object.keys(data.errors)[0] : null;
        const error = new Error(field ? data.errors[field][0] : (data.message ?? ''));
        error.field = field;
        throw error;
    }

    return data;
}

// To the address the server named. Only the fragment differs (back to the
// profile): assigning it would merely scroll, so the page is loaded again.
function go(url) {
    const target = new URL(url, window.location.href);

    if (target.pathname === window.location.pathname && target.search === window.location.search) {
        window.location.hash = target.hash;
        window.location.reload();

        return;
    }

    window.location.assign(target.href);
}

// The user closed the device's prompt or let it run out - no error of ours.
function cancelled(error) {
    return error?.name === 'NotAllowedError' || error?.name === 'AbortError';
}

export function passkeysRegistrieren(Alpine) {
    // Sign-in page: one button, no user name - the device offers the passkeys
    // it holds for this installation.
    Alpine.data('passkeyLogin', (urls, texts) => ({
        supported: false,
        busy: false,
        error: '',
        init() {
            this.supported = browserSupportsWebAuthn();
        },
        async signIn() {
            if (this.busy) {
                return;
            }
            this.busy = true;
            this.error = '';

            try {
                const options = await post(urls.options);
                const answer = await startAuthentication({ optionsJSON: options });
                const remember = document.getElementById('remember_me')?.checked ?? false;
                const result = await post(urls.login, { credential: JSON.stringify(answer), remember });

                go(result.redirect);
            } catch (error) {
                this.error = cancelled(error) ? texts.cancelled : (error.message || texts.failed);
                this.busy = false;
            }
        },
    }));

    // Profile: name, current password, maybe the mail code - then the device
    // creates the passkey and the server stores its public key.
    Alpine.data('passkeyRegister', (urls, texts) => ({
        supported: false,
        // Browsers offer passkeys only over HTTPS (or localhost) - worth
        // saying apart from "this browser cannot", which sends people off
        // looking for another browser.
        insecure: ! window.isSecureContext,
        busy: false,
        name: '',
        password: '',
        mailCode: '',
        error: '',
        field: '',
        init() {
            this.supported = browserSupportsWebAuthn();
        },
        hasError(field) {
            return this.field === field;
        },
        async add() {
            if (this.busy) {
                return;
            }
            this.busy = true;
            this.error = '';
            this.field = '';

            try {
                const options = await post(urls.options, { name: this.name, password: this.password, mail_code: this.mailCode });
                // The password is checked; it need not stay in the page.
                this.password = '';
                const answer = await startRegistration({ optionsJSON: options });
                const result = await post(urls.store, { credential: JSON.stringify(answer) });

                go(result.redirect);
            } catch (error) {
                if (cancelled(error)) {
                    this.error = texts.cancelled;
                } else if (error?.name === 'InvalidStateError') {
                    this.error = texts.exists;
                } else {
                    this.error = error.message || texts.failed;
                    this.field = error.field ?? '';
                }
                this.busy = false;
            }
        },
    }));
}
