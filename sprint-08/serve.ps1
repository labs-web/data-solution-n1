# Script de lancement du serveur local PHP (Niveau N1)
# Ce script lance le serveur interne de PHP dans src/ et force l'affichage de toutes les erreurs.

Write-Host "=========================================" -ForegroundColor Cyan
Write-Host "🚀 Lancement du Serveur de Développement 🚀" -ForegroundColor Cyan
Write-Host "=========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "🌐 Le site sera disponible à l'adresse :" -ForegroundColor Yellow
Write-Host "   👉 http://localhost:8000" -ForegroundColor Green
Write-Host ""
Write-Host "🛑 Pour arrêter le serveur, appuyez sur CTRL+C" -ForegroundColor Red
Write-Host ""

# Lancement du serveur PHP dans src/ avec l'affichage des erreurs activé
php -d display_errors=1 -d error_reporting=E_ALL -S localhost:8000 -t src
