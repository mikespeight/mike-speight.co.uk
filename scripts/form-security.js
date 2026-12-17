document.addEventListener('DOMContentLoaded', function () {

    const form = document.querySelector(
        '#contactForm, #cvDownloadForm'
    );

    if (!form) {
        return;
    }

    const formSource = form.querySelector(
        'input[name="form_source"]'
    );

    const securityToken = form.querySelector(
        'input[name="security_token"]'
    );

    if (!formSource || !securityToken) {
        return;
    }

    // Request a server-generated security token
    async function initialiseFormSecurity() {

        try {

            const response = await fetch(
                'form-security.php?form_source=' +
                encodeURIComponent(formSource.value),
                {
                    method: 'GET',
                    credentials: 'same-origin',
                    cache: 'no-store'
                }
            );

            if (!response.ok) {
                throw new Error('Unable to initialise form security');
            }

            const data = await response.json();

            if (typeof data.token !== 'string' ||
                !/^[a-f0-9]{64}$/.test(data.token)) {
                throw new Error('Invalid security token');
            }

            securityToken.value = data.token;

        } catch (error) {

            securityToken.value = '';

            console.error('Form security error:', error);

        }
    }

    initialiseFormSecurity();

});
