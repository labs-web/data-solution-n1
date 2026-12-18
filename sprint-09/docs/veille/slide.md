# Veille technologique : Sécurité Web, sessions PHP et hachage bcrypt (`T.161.191`)

- **Auteur :** Référence Formateur (N1)
- **Session de réalisation :** S9
- **Session préparée :** S10 — Authentification Admin
- **Lien public de la slide :** https://docs.google.com/presentation/d/exemple-veille-sessions-bcrypt-n1

## Synthèse de ma veille technologique
- **Définition en une phrase :** L'authentification sécurisée repose sur le stockage de mots de passe hachés (`password_hash` / `password_verify` avec bcrypt) et le maintien de la session côté serveur via `$_SESSION`.
- **Problème résolu pour le projet :** Protège l'accès à `src/admin/` pour empêcher tout visiteur anonyme de créer, modifier ou supprimer des articles et catégories.
- **Mes 3 mots-clés :** `password_hash()` / `password_verify()` — Superglobale `$_SESSION` — Contrôle d'accès (`check.php`)
