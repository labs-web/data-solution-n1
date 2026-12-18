// UA.121.11 (T.121.113, T.121.115) : Opérations et gestion d'un article
const titreArticle = "Premiers pas avec JavaScript";
const motsParMinute = 200;
const nombreMots = 1000;

const tempsLectureMinutes = nombreMots / motsParMinute;

console.log("Article :", titreArticle);
console.log("Temps de lecture estimé :", tempsLectureMinutes, "minutes");

// Saisie interactive optionnelle avec prompt-sync (T.121.115)
try {
    const prompt = require("prompt-sync")();
    const vues = Number(prompt("Nombre de vues aujourd'hui : "));
    const commentaires = Number(prompt("Nombre de commentaires : "));
    if (!Number.isNaN(vues) && !Number.isNaN(commentaires)) {
        const totalInteractions = vues + commentaires;
        console.log("Total des interactions :", totalInteractions);
    }
} catch (_e) {
    console.log("Mode sans prompt-sync : exécutez `npm install` pour tester la saisie.");
}
