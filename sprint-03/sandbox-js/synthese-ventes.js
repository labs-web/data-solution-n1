// UA.121.13 (T.121.136) : Analyser une collection d'objets
const articles = [
    { titre: "HTML5 sémantique", vues: 120 },
    { titre: "CSS Flexbox", vues: 250 },
    { titre: "Tableaux JS", vues: 180 }
];

let totalVues = 0;
let plusPopulaire = articles[0];

for (const art of articles) {
    totalVues += art.vues;
    if (art.vues > plusPopulaire.vues) {
        plusPopulaire = art;
    }
}

console.log("Total des vues :", totalVues);
console.log("Article le plus lu :", plusPopulaire.titre);
