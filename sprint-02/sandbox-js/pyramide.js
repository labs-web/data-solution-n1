// UA.121.12 (T.121.126) : Construire une pyramide d'étoiles
const hauteur = 5;

for (let ligne = 1; ligne <= hauteur; ligne++) {
    let etoiles = "";
    for (let colonne = 1; colonne <= ligne; colonne++) {
        etoiles = etoiles + "*";
    }
    console.log(etoiles);
}
