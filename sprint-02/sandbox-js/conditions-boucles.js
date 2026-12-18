// UA.121.12 : Conditions et boucles en JavaScript (Node.js)
const tempsLecture = 5;

if (tempsLecture >= 5) {
    console.log("Article détaillé");
} else {
    console.log("Lecture rapide");
}

const vuesParJour = [12, 18, 25, 30, 15];
let totalVues = 0;

for (let i = 0; i < vuesParJour.length; i++) {
    totalVues = totalVues + vuesParJour[i];
}

console.log("Total des vues sur 5 jours :", totalVues);

// Pyramide d'étoiles simple (T.121.126)
for (let ligne = 1; ligne <= 4; ligne++) {
    console.log("*".repeat(ligne));
}
