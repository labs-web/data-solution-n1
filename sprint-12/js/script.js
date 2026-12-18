// script.js : Comportements DOM publics (JavaScript Vanilla)
document.addEventListener('DOMContentLoaded', function () {
    // 1. Mise en évidence du lien actif dans la navigation principale
    const cheminActuel = window.location.pathname.split('/').pop() || 'index.php';
    const liensNav = document.querySelectorAll('.liens-navigation a');

    liensNav.forEach(function (lien) {
        const cible = lien.getAttribute('href');
        if (cible === cheminActuel) {
            lien.classList.add('actif');
        }
    });

    // 2. Défilement fluide sur les ancres internes (#articles)
    const liensAncre = document.querySelectorAll('a[href^="#"]');
    liensAncre.forEach(function (lien) {
        lien.addEventListener('click', function (event) {
            const idCible = lien.getAttribute('href');
            if (idCible && idCible.length > 1) {
                const elementCible = document.querySelector(idCible);
                if (elementCible) {
                    event.preventDefault();
                    elementCible.scrollIntoView({ behavior: 'smooth' });
                }
            }
        });
    });
});
