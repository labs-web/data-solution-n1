// admin.js : Interactions DOM de l'administration (JavaScript Vanilla)
document.addEventListener('DOMContentLoaded', function () {
    // Confirmation de suppression sans onclick en ligne
    const boutonsSuppression = document.querySelectorAll('.js-confirm-delete');
    boutonsSuppression.forEach(function (bouton) {
        bouton.addEventListener('click', function (event) {
            const message = bouton.getAttribute('data-confirm') || 'Voulez-vous vraiment supprimer cet élément ?';
            if (!window.confirm(message)) {
                event.preventDefault();
            }
        });
    });
});
