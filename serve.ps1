# Script de lancement du serveur local PHP (Snapshots Sprints N1)
# Lance un serveur PHP unique à la racine de data-solution-n1/ pour accéder aux 12 sprints.

Write-Host "=====================================================" -ForegroundColor Cyan
Write-Host "Lancement du Portail Snapshots Blog N1 (S01 - S12)" -ForegroundColor Cyan
Write-Host "=====================================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "Portail des sprints disponible à l'adresse :" -ForegroundColor Yellow
Write-Host "   http://localhost:8000" -ForegroundColor Green
Write-Host ""
Write-Host "Pour arrêter le serveur, appuyez sur CTRL+C" -ForegroundColor Red
Write-Host ""

php -d display_errors=1 -d error_reporting=E_ALL -S localhost:8000
