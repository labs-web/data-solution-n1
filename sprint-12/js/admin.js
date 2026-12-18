// admin.js : Interactions DOM de l'administration (JavaScript Vanilla)
document.addEventListener('DOMContentLoaded', function () {
    // 1. Confirmation de suppression sans onclick en ligne
    const boutonsSuppression = document.querySelectorAll('.js-confirm-delete');
    boutonsSuppression.forEach(function (bouton) {
        bouton.addEventListener('click', function (event) {
            const message = bouton.getAttribute('data-confirm') || 'Voulez-vous vraiment supprimer cet élément ?';
            if (!window.confirm(message)) {
                event.preventDefault();
            }
        });
    });

    // 2. Validation côté client du formulaire de connexion (S10+)
    const formLogin = document.querySelector('.js-form-login');
    if (formLogin) {
        formLogin.setAttribute('novalidate', '');
        const zoneErreur = document.querySelector('.js-login-erreur');
        const champEmail = formLogin.querySelector('#email');
        const champPassword = formLogin.querySelector('#password');

        formLogin.addEventListener('submit', function (event) {
            const email = champEmail ? champEmail.value.trim() : '';
            const password = champPassword ? champPassword.value.trim() : '';
            const motifEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            let messageErreur = '';

            if (email === '') {
                messageErreur = 'Veuillez saisir votre adresse email.';
            } else if (!motifEmail.test(email)) {
                messageErreur = 'Veuillez saisir une adresse email valide.';
            } else if (password === '') {
                messageErreur = 'Veuillez saisir votre mot de passe.';
            }

            if (messageErreur !== '') {
                event.preventDefault();
                if (zoneErreur) {
                    zoneErreur.textContent = messageErreur;
                    zoneErreur.hidden = false;
                }
            } else if (zoneErreur) {
                zoneErreur.textContent = '';
                zoneErreur.hidden = true;
            }
        });
    }

    // 3. Interaction sur la recherche et les filtres (S11+)
    const selectCategorie = document.querySelector('.js-filtre-categorie');
    if (selectCategorie && selectCategorie.form) {
        selectCategorie.addEventListener('change', function () {
            selectCategorie.form.submit();
        });
    }

    const champsRecherche = document.querySelectorAll('input[name="q"]');
    champsRecherche.forEach(function (champ) {
        champ.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && champ.value !== '') {
                champ.value = '';
            }
        });
    });

    const liensReset = document.querySelectorAll('.js-reset-filtres');
    liensReset.forEach(function (lien) {
        lien.addEventListener('click', function () {
            champsRecherche.forEach(function (champ) {
                champ.value = '';
            });
        });
    });
});
