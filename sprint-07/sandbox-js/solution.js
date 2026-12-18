// ==============================================================
// Livrable S7 : Résolution algorithmique (UA.121.15 — T.121.156)
// Exécution : node solution.js
// ==============================================================

// 1. Calcul de la moyenne générale
function calculerMoyenne(notes) {
    let somme = 0;
    for (let i = 0; i < notes.length; i++) {
        somme += notes[i];
    }
    return somme / notes.length;
}

// 2. Recherche de la note maximale
function trouverMaximum(notes) {
    let max = notes[0];
    for (let i = 1; i < notes.length; i++) {
        if (notes[i] > max) {
            max = notes[i];
        }
    }
    return max;
}

// 3. Comptage des admis (seuil >= 10)
function compterAdmis(notes) {
    let compteur = 0;
    for (let i = 0; i < notes.length; i++) {
        if (notes[i] >= 10) {
            compteur++;
        }
    }
    return compteur;
}

// Programme principal : exécution de l'analyse
let notesGroupe = [12, 8, 15, 9, 17, 6, 14, 10];

let moy = calculerMoyenne(notesGroupe);
let max = trouverMaximum(notesGroupe);
let admis = compterAdmis(notesGroupe);

console.log("=== BILAN GLOBAL DU GROUPE ===");
console.log("Effectif total : " + notesGroupe.length + " apprenants");
console.log("Moyenne générale : " + moy + " / 20");
console.log("Note maximale : " + max + " / 20");
console.log("Apprenants admis : " + admis + " / " + notesGroupe.length);
