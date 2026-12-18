// UA.121.12 (T.121.122, T.121.124) : Structures conditionnelles
const tempsLecture = 5;
const estPublie = true;

if (estPublie && tempsLecture >= 5) {
    console.log("Article publié et détaillé");
} else if (estPublie) {
    console.log("Article publié (lecture rapide)");
} else {
    console.log("Brouillon en attente");
}
