import { Passkeys } from '@laravel/passkeys';

const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

async function requestJson(url, method = 'GET', payload) {
    if (!csrfToken) {
        throw new Error('The CSRF token is missing.');
    }

    const response = await fetch(url, {
        method,
        headers: {
            Accept: 'application/json',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
        },
        ...(payload ? { body: JSON.stringify(payload) } : {}),
    });
    const data = response.headers
        .get('content-type')
        ?.includes('application/json')
        ? await response.json()
        : null;

    if (!response.ok) {
        throw new Error(
            data?.message ?? `Request failed (${response.status}).`,
        );
    }

    return data;
}

function showError(element, error) {
    if (!element) {
        return;
    }

    element.textContent =
        error instanceof Error ? error.message : String(error);
    element.classList.remove('hidden');
}

function clearError(element) {
    if (!element) {
        return;
    }

    element.textContent = '';
    element.classList.add('hidden');
}

function setBusy(button, busy) {
    if (button) {
        button.disabled = busy;
    }
}

if (!Passkeys.isSupported()) {
    document.querySelectorAll('[data-passkey-verify]').forEach((button) => {
        button.classList.add('hidden');
    });
    document
        .querySelectorAll('[data-passkey-unsupported]')
        .forEach((message) => {
            message.classList.remove('hidden');
        });
}

document.addEventListener('click', async (event) => {
    if (!(event.target instanceof Element)) {
        return;
    }

    const verifyButton = event.target.closest('[data-passkey-verify]');

    if (verifyButton) {
        const errorElement =
            verifyButton.parentElement.querySelector('[data-passkey-error]') ??
            document.querySelector('[data-passkey-error]');
        clearError(errorElement);
        setBusy(verifyButton, true);

        try {
            const routes = {
                ...(verifyButton.dataset.options
                    ? { options: verifyButton.dataset.options }
                    : {}),
                ...(verifyButton.dataset.submit
                    ? { submit: verifyButton.dataset.submit }
                    : {}),
            };
            const response = await Passkeys.verify(
                Object.keys(routes).length ? { routes } : {},
            );

            window.location.assign(response.redirect ?? '/dashboard');
        } catch (error) {
            showError(errorElement, error);
            setBusy(verifyButton, false);
        }

        return;
    }

    const twoFactorButton = event.target.closest(
        '[data-two-factor-enable], [data-two-factor-disable]',
    );

    if (twoFactorButton) {
        const root = twoFactorButton.closest('[data-two-factor]');
        const errorElement = root.querySelector('[data-two-factor-error]');
        clearError(errorElement);
        setBusy(twoFactorButton, true);

        try {
            const enabling = twoFactorButton.hasAttribute(
                'data-two-factor-enable',
            );
            await requestJson(
                enabling ? root.dataset.enableUrl : root.dataset.disableUrl,
                enabling ? 'POST' : 'DELETE',
            );

            if (!enabling || root.dataset.requiresConfirmation !== 'true') {
                window.location.reload();
                return;
            }

            const [qrCode, setupKey] = await Promise.all([
                requestJson(root.dataset.qrUrl),
                requestJson(root.dataset.secretUrl),
            ]);

            if (!qrCode?.svg || !setupKey?.secretKey) {
                throw new Error(
                    'The two-factor setup details could not be loaded.',
                );
            }

            root.querySelector('[data-two-factor-qr]').innerHTML = qrCode.svg;
            root.querySelector('[data-two-factor-secret]').textContent =
                setupKey.secretKey;
            root.querySelector('[data-two-factor-controls]').classList.add(
                'hidden',
            );
            root.querySelector('[data-two-factor-setup]').classList.remove(
                'hidden',
            );
        } catch (error) {
            showError(errorElement, error);
            setBusy(twoFactorButton, false);
        }
    }

    const recoveryButton = event.target.closest(
        '[data-recovery-load], [data-recovery-regenerate]',
    );

    if (recoveryButton) {
        const root = recoveryButton.closest('[data-two-factor]');
        const errorElement = root.querySelector('[data-two-factor-error]');
        const codesElement = root.querySelector('[data-recovery-codes]');
        clearError(errorElement);
        setBusy(recoveryButton, true);

        try {
            if (recoveryButton.hasAttribute('data-recovery-regenerate')) {
                await requestJson(root.dataset.regenerateUrl, 'POST');
            }

            const codes = await requestJson(root.dataset.recoveryUrl);

            if (!Array.isArray(codes)) {
                throw new Error('The recovery codes could not be loaded.');
            }

            codesElement.textContent = codes.join('\n');
            codesElement.classList.remove('hidden');
        } catch (error) {
            showError(errorElement, error);
        } finally {
            setBusy(recoveryButton, false);
        }
    }
});

document.addEventListener('submit', async (event) => {
    if (!(event.target instanceof HTMLFormElement)) {
        return;
    }

    const passkeyForm = event.target.closest('[data-passkey-register]');

    if (passkeyForm) {
        event.preventDefault();
        const button = passkeyForm.querySelector('button[type="submit"]');
        const errorElement = passkeyForm.parentElement.querySelector(
            '[data-passkey-error]',
        );
        clearError(errorElement);
        setBusy(button, true);

        try {
            const nameValue = new FormData(passkeyForm).get('name');
            const name = typeof nameValue === 'string' ? nameValue.trim() : '';

            if (!name) {
                throw new Error('Enter a name for this passkey.');
            }

            await Passkeys.register({ name });
            window.location.reload();
        } catch (error) {
            showError(errorElement, error);
            setBusy(button, false);
        }

        return;
    }

    const confirmationForm = event.target.closest('[data-two-factor-confirm]');

    if (confirmationForm) {
        event.preventDefault();
        const root = confirmationForm.closest('[data-two-factor]');
        const errorElement = root.querySelector('[data-two-factor-error]');
        const button = confirmationForm.querySelector('button[type="submit"]');
        clearError(errorElement);
        setBusy(button, true);

        try {
            const codeValue = new FormData(confirmationForm).get('code');
            const code = typeof codeValue === 'string' ? codeValue : '';

            if (!code) {
                throw new Error('Enter the authentication code.');
            }

            await requestJson(root.dataset.confirmUrl, 'POST', { code });
            window.location.reload();
        } catch (error) {
            showError(errorElement, error);
            setBusy(button, false);
        }
    }
});
