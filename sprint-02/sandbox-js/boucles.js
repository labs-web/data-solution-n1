// UA.121.12 (T.121.123, T.121.125) : Boucles itératives
const vuesParJour = [12, 18, 25, 30, 15];
let totalVues = 0;

for (let i = 0; i < vuesParJour.length; i++) {
    totalVues = totalVues + vuesParJour[i];
}

console.log("Total des vues sur 5 jours :", totalVues);

let compteur = 1;
while (compteur <= 3) {
    console.log("Article numéro :", compteur);
    compteur = compteur + 1;
}
