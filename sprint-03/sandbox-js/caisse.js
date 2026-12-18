// UA.121.13 (T.121.134) : Filtrage et accumulateurs
const mots = ["Web", "JavaScript", "CSS", "Flexbox", "HTML"];
let motsLongs = 0;
for (const mot of mots) {
    if (mot.length > 4) motsLongs++;
}

const nombres = [2, 5, 8, 3, 10];
let sommePairs = 0;
for (const n of nombres) {
    if (n % 2 === 0) sommePairs += n;
}

console.log("Mots > 4 lettres :", motsLongs);
console.log("Somme des pairs :", sommePairs);
