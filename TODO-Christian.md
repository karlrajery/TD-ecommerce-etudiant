# TODO — Christian — TD E-commerce FlightPHP (Hexashop, SQLite)

Binôme : **Christian** et **Karl** (voir `TODO-Karl.md`)
Livrables : projet FlightPHP fonctionnel, `data/shop.db`, `sql/schema.sql`, `JOURNAL-DE-TRAVAIL.md`, le tout dans le dépôt Git.

Ma part : le socle technique, la boutique (catégories, liste, fiche) et le CRUD des catégories.
La part de Karl : le backoffice des produits, les photos multiples et les validations.

---

## Règles de travail (valables pour tout le TD)

- Configurer `git config user.name` et `git config user.email` avec mon compte avant le 1er commit (identiques à la section 1 du journal)
- Messages de commit au format `[etape-N] description courte`
- Remplir le journal **pendant** le travail : section 3 après chaque séance, section 4 à chaque prompt IA (copié tel quel), section 5 à chaque erreur
- `git pull` avant de modifier le journal, et commiter le journal seul (`[etape-N] journal : ...`) pour éviter les conflits
- Je suis le seul à modifier `public/index.php` : les routes du backoffice sont dans des fichiers séparés (voir étape 0)
- `shop.db` est binaire : en cas de conflit, ne pas fusionner, régénérer avec `sqlite3 data/shop.db < sql/schema.sql`

---

## Étape 0 — Installation FlightPHP, layout, header, footer, chemins `/assets`

- [x] (C+K) Créer le dépôt Git, ajouter le `.gitignore` (`vendor/`, `public/uploads/*`, `!public/uploads/.gitkeep`), inviter Karl
- [x] (C) `composer require flightphp/core` (commiter `composer.json` et `composer.lock`)
- [x] (C) Créer l'arborescence : `public`, `app/views/partials`, `app/views/admin`, `app/models`, `data`, `sql`
- [x] (C) Écrire `public/index.php` : autoload, chemin des vues, connexion PDO SQLite, route `/`
- [x] (C) Dans `public/index.php`, faire les `require` de `app/helpers.php`, `app/helpers_admin.php`, `app/routes_admin_produits.php`, `app/routes_admin_categories.php`
- [x] (C) Créer ces 3 fichiers vides (`<?php` seulement) pour que Karl et moi ne touchions jamais au même fichier : `app/helpers_admin.php` et `app/routes_admin_produits.php` seront remplis par Karl, `app/routes_admin_categories.php` par moi
- [x] (C) Copier `assets/` du template dans `public/assets/`
- [ ] (C) Créer `layout.php`, `partials/header.php`, `partials/footer.php` à partir de `index.html`
- [ ] (C) Créer `home.php` (bannière, sections)
- [ ] (C) Écrire la fonction `page($vue, $donnees, $titre)` dans `app/helpers.php`
- [ ] (C) Corriger tous les chemins CSS, JS, images : ils doivent commencer par `/assets/...`
- [ ] (C) Remplacer les liens `index.html`, `products.html`, `single-product.html` par `/` ou `#` pour l'instant
- [ ] (C+K) Vérifier que `http://localhost:8000/` s'affiche avec le style complet, puis commit sur `main`
- [ ] (C) Journal : section 3 (entrée de séance), section 5 si piège sur les chemins

## Étape 1 — Table `categorie`, menu issu de la base

- [ ] (C+K) Valider ensemble le schéma complet des 3 tables (`categorie`, `produit`, `photo_produit`) avant de se séparer
- [ ] (C) Écrire `sql/schema.sql` : `categorie` (id, nom) + insertion Men's, Women's, Kid's
- [ ] (C) Générer `data/shop.db` avec `sqlite3 data/shop.db < sql/schema.sql`
- [ ] (C) `app/models/categorie.php` : fonction `liste_categories()`
- [ ] (C) Appeler `liste_categories()` dans `page()` pour que le header reçoive toujours `$categories`
- [ ] (C) `partials/header.php` : boucle `foreach`, liens vers `/categorie/@id`
- [ ] (C) Test : ajouter une 4e catégorie directement dans la base, elle apparaît dans le menu sans toucher au code (puis la supprimer)
- [ ] (C) Commit `[etape-1] ...`, fusion dans `main`, prévenir Karl
- [ ] (C) Journal : section 3 + section 4 pour chaque prompt

## Étape 2 — Table `produit`, liste des produits d'une catégorie

- [ ] (C) Ajouter dans `sql/schema.sql` la table `produit` (id, nom, prix, description, note, photo, categorie_id)
- [ ] (C) Ajouter la table `photo_produit` (id, produit_id, fichier) telle que validée avec Karl, pour qu'il n'ait pas à modifier le schéma
- [ ] (C) Insérer au moins 3 produits par catégorie (images du template : men-01.jpg, etc.)
- [ ] (C) Régénérer `shop.db`, commit, prévenir Karl (il en a besoin pour l'étape 4)
- [ ] (C) `app/models/produit.php` : `produits_par_categorie($idCategorie)` avec requête préparée
- [ ] (C) Route `/categorie/@id:[0-9]+`
- [ ] (C) Vue `produits.php` : photo, nom, étoiles, prix (bloc `.item` du template)
- [ ] (C) Afficher le nom de la catégorie en titre de page
- [ ] (C) Liens sur la photo et l'icône œil vers `/produit/@id`
- [ ] (C) `htmlspecialchars` sur tous les textes affichés
- [ ] (C) Commit `[etape-2] ...`, fusion dans `main`
- [ ] (C) Journal : sections 3, 4, 5

## Étape 3 — Fiche produit

- [ ] (C) `fiche_produit($id)` : retourne un produit ou `null`
- [ ] (C) Route `/produit/@id:[0-9]+` avec `Flight::notFound()` si le produit n'existe pas
- [ ] (C) Vue `fiche.php` : nom, prix, étoiles, description, photo
- [ ] (C) Vérifier que le « Total » varie avec la quantité (`quantity.js`)
- [ ] (C) Une fois `photos_du_produit($id)` livrée par Karl (étape 6) : afficher toutes les photos du produit
- [ ] (C) Commit `[etape-3] ...`, fusion dans `main`
- [ ] (C) Journal : sections 3, 4, 5

## Étape 7 — CRUD des catégories (la partie validations produit est à Karl)

Fichiers : `app/models/admin_categorie.php`, `app/routes_admin_categories.php`, `app/views/admin/categories/`. Utilise `page_admin()` de Karl (livrée à l'étape 0 de Karl).

- [ ] (C) `GET /admin/categories` : liste
- [ ] (C) Ajout : `GET` + `POST /admin/categories/ajout`
- [ ] (C) Modification : `GET` + `POST /admin/categories/@id/modifier`
- [ ] (C) Suppression par POST avec confirmation `confirm()`
- [ ] (C) Refuser la suppression d'une catégorie qui contient des produits, avec un message d'erreur
- [ ] (C) Requêtes préparées et `htmlspecialchars` partout
- [ ] (C) Commit `[etape-7] ...`, fusion dans `main`
- [ ] (C) Journal : sections 3, 4, 5

---

## Rendu

- [ ] (C+K) Relecture croisée du code de l'autre (requêtes préparées, échappement, organisation)
- [ ] (C+K) Tester sur un clone neuf : `composer install` puis `php -S localhost:8000 -t public`
- [ ] (C+K) Tester les deux parcours : boutique (accueil, catégorie, fiche) et backoffice (produits, catégories)
- [ ] (C) Section 1 du journal : lien du dépôt, hash du dernier commit, accès donné à l'enseignant
- [ ] (C) Section 2 du journal : statuts finaux et hash des commits
- [ ] (C) Section 3 : mes entrées de séance (une par séance)
- [ ] (C) Section 4 : tous mes prompts, avec utilisation, vérification et explication avec mes mots, plus le récapitulatif
- [ ] (C) Section 6 : coller `git shortlog -sne --all`, remplir mes commits et ma part, répondre aux 4 questions (colonne étudiant 1, 3 lignes maximum)
- [ ] (C+K) Section 7 : auto-évaluation, remplie ensemble
- [ ] (C) Supprimer les lignes d'exemple du journal (une seule fois), cocher la liste de contrôle de la section 8
- [ ] (C) Dernier commit sur `main`, vérifier que le hash renseigné est le bon
