// UA.121.11 (T.121.116) : Échanger les valeurs de deux variables
let premierArticle = "Introduction au Web";
let secondArticle = "Découvrir JavaScript";

console.log("Avant échange :", premierArticle, "|", secondArticle);

const temporaire = premierArticle;
premierArticle = secondArticle;
secondArticle = temporaire;

console.log("Après échange :", premierArticle, "|", secondArticle);
