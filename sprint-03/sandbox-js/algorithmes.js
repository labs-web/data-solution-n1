// UA.121.13 (T.121.135) : Algorithmes élémentaires sur un tableau
const auteurs = ["Ali", "Nadia", "Karim", "Salma"];
let position = -1;

for (let i = 0; i < auteurs.length; i++) {
    if (auteurs[i] === "Nadia") {
        position = i;
        break;
    }
}

console.log("Position de Nadia :", position);
