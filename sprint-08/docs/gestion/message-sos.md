# Demande d'aide structurée — Sprint S8 (`T.152.261`)

### 1. Ce que je souhaite accomplir
Insérer une nouvelle catégorie dans la table `categories` depuis le formulaire `src/admin/categories/form.php`.

### 2. Ce qui se produit actuellement
L'insertion échoue avec l'erreur PDO :
`SQLSTATE[23000]: Integrity constraint violation: 1048 Column 'libelle' cannot be null in src/admin/categories/form.php`.

### 3. Ce que j'ai déjà essayé
1. J'ai vérifié dans phpMyAdmin : la table `categories` existe et la colonne `libelle` est en `VARCHAR(50) NOT NULL`.
2. J'ai inspecté `$_POST` avant la requête : le champ du formulaire ne correspondait pas au nom attendu dans `$_POST`.
3. J'ai vérifié la requête préparée `INSERT INTO categories (libelle, couleur) VALUES (:libelle, :couleur)`.

### 4. Le point précis où je suis bloqué
Pourquoi l'attribut `name` du champ HTML et la clé lue dans `$_POST` doivent-ils être strictement identiques pour éviter la valeur `null` ?
