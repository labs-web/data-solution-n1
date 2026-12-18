// UA.121.11 (T.121.111, T.121.112, T.121.114) : Variables et entrées-sorties
const nomAuteur = "Madani Ali";
const titreBlog = "Mon Blog Personnel";
let nombreArticles = 3;

console.log("Bienvenue sur " + titreBlog);
console.log("Auteur :", nomAuteur);
console.log("Nombre initial d'articles :", nombreArticles);

nombreArticles = nombreArticles + 1;
console.log("Nombre mis à jour d'articles :", nombreArticles);

// Entrée clavier optionnelle avec prompt-sync (T.121.114)
try {
    const prompt = require("prompt-sync")();
    const lecteur = prompt("Quel est votre prénom ? ");
    if (lecteur) {
        console.log("Bonjour " + lecteur + ", bonne lecture !");
    }
} catch (_e) {
    console.log("Mode sans prompt-sync : exécutez `npm install` pour tester la saisie.");
}
