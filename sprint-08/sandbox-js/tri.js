// ==============================================================
// Livrable S8 : Tri par sélection (UA.121.16 — T.121.166)
// Exécution : node tri.js
// ==============================================================

function trouverIndexCible(tableau, debut, ordre) {
    let indexCible = debut;
    for (let i = debut + 1; i < tableau.length; i++) {
        let doitRemplacer = (ordre === "croissant")
            ? (tableau[i] < tableau[indexCible])
            : (tableau[i] > tableau[indexCible]);

        if (doitRemplacer) {
            indexCible = i;
        }
    }
    return indexCible;
}

function echanger(tableau, i, j) {
    let temp = tableau[i];
    tableau[i] = tableau[j];
    tableau[j] = temp;
}

function trierCollection(tableau, ordre) {
    for (let i = 0; i < tableau.length - 1; i++) {
        let indexCible = trouverIndexCible(tableau, i, ordre);
        echanger(tableau, i, indexCible);
    }
    return tableau;
}

let scores = [88, 95, 72, 60, 99, 81];
console.log("Scores initiaux : " + scores);

trierCollection(scores, "decroissant");
console.log("Classement décroissant : " + scores);
console.log("Podium (Top 3) : 1er=" + scores[0] + ", 2e=" + scores[1] + ", 3e=" + scores[2]);
