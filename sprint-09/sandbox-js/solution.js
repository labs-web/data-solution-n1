// ==============================================================
// Livrable S9 : Décomposition de traitement complet (UA.121.17 — T.121.176)
// Exécution : node solution.js
// ==============================================================

function filtrerAdmis(notes) {
    let admis = [];
    for (let n of notes) {
        if (n >= 10) {
            admis.push(n);
        }
    }
    return admis;
}

function calculerMoyenne(notes) {
    if (notes.length === 0) return 0;
    let somme = 0;
    for (let n of notes) {
        somme += n;
    }
    return somme / notes.length;
}

function trouverMaximum(notes) {
    if (notes.length === 0) return 0;
    let max = notes[0];
    for (let i = 1; i < notes.length; i++) {
        if (notes[i] > max) {
            max = notes[i];
        }
    }
    return max;
}

function genererBilanPromotion(toutesLesNotes) {
    let admises = filtrerAdmis(toutesLesNotes);
    let moyenneGenerale = calculerMoyenne(toutesLesNotes);
    let moyenneAdmis = calculerMoyenne(admises);
    let meilleureNote = trouverMaximum(admises);

    return {
        totalCandidats: toutesLesNotes.length,
        nombreAdmis: admises.length,
        moyenneGenerale: moyenneGenerale,
        moyenneAdmis: moyenneAdmis,
        meilleureNote: meilleureNote
    };
}

let notesPromotion = [14, 8, 18, 6, 12, 16, 10];
let bilan = genererBilanPromotion(notesPromotion);

console.log("Nombre total de candidats : " + bilan.totalCandidats);
console.log("Nombre d'admis : " + bilan.nombreAdmis);
console.log("Moyenne générale : " + bilan.moyenneGenerale + " / 20");
console.log("Moyenne des admis : " + bilan.moyenneAdmis + " / 20");
console.log("Meilleure note : " + bilan.meilleureNote + " / 20");
