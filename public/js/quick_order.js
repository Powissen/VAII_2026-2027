document.addEventListener('click', async (event) => {
    if (!(event.target instanceof Element)) {
        return;
    }

    const button = event.target.closest('[data-quick-order]');
    if (!(button instanceof HTMLButtonElement) || button.disabled) {
        return;
    }

    const originalText = button.textContent;
    button.disabled = true;
    button.textContent = 'Vytváram objednávku...';

    try {
        const response = await fetch(button.dataset.orderUrl, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: new URLSearchParams({
                product_id: button.dataset.productId,
                csrf_token: button.dataset.csrfToken,
            }),
        });

        let result;
        try {
            result = await response.json();
        } catch {
            throw new Error('Server vrátil neplatnú odpoveď. Skús objednávku vytvoriť znova.');
        }
        if (!response.ok) {
            throw new Error(typeof result.error === 'string'
                ? result.error
                : 'Objednávku sa nepodarilo vytvoriť.');
        }
        if (typeof result.redirectUrl !== 'string') {
            throw new Error('Quick order response did not include a redirect URL.');
        }

        if (typeof result.message === 'string') {
            window.alert(result.message);
        }

        const destination = new URL(result.redirectUrl, window.location.href);
        if (destination.origin !== window.location.origin) {
            throw new Error('Quick order response included an external redirect URL.');
        }
        window.location.assign(destination.href);
    } catch (error) {
        button.disabled = false;
        button.textContent = originalText;
        window.alert(error instanceof Error ? error.message : 'Objednávku sa nepodarilo vytvoriť. Skús to znova.');
        console.error(error);
    }
});
