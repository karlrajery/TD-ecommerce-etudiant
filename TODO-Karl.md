# TODO — Karl — TD E-commerce FlightPHP (Hexashop, SQLite)

Binôme : **Christian** et **Karl** (voir `TODO-Christian.md`)
Livrables : projet FlightPHP fonctionnel, `data/shop.db`, `sql/schema.sql`, `JOURNAL-DE-TRAVAIL.md`, le tout dans le dépôt Git.

Ma part : le backoffice des produits (liste, ajout, modification, suppression), les photos multiples et les validations.
La part de Christian : le socle technique, la boutique (catégories, liste, fiche) et le CRUD des catégories.

---

## Règles de travail (valables pour tout le TD)

- [X] Configurer `git config user.name` et `git config user.email` avec mon compte avant le 1er commit (identiques à la section 1 du journal)
- [X] Messages de commit au format `[etape-N] description courte`
- [X] Remplir le journal **pendant** le travail : section 3 après chaque séance, section 4 à chaque prompt IA (copié tel quel), section 5 à chaque erreur
- [X] `git pull` avant de modifier le journal, et commiter le journal seul (`[etape-N] journal : ...`) pour éviter les conflits
- [X] Ne pas modifier `public/index.php` (c'est Christian) : mes routes vont dans `app/routes_admin_produits.php`, ma fonction de rendu dans `app/helpers_admin.php`
- [X] Ne pas modifier le schéma ni `shop.db` sans prévenir Christian ; `shop.db` est binaire, en cas de conflit le régénérer avec `sqlite3 data/shop.db < sql/schema.sql`

---

## Étape 0 — Appui au socle (Christian fait l'installation et le layout de la boutique)

- [X] (K) Cloner le dépôt créé par Christian, vérifier le `.gitignore` (`vendor/`, `public/uploads/*`, `!public/uploads/.gitkeep`)
- [X] (K) `composer install`, lancer `php -S localhost:8000 -t public` et vérifier que l'accueil s'affiche
- [X] (K) Vérifier que `public/uploads/` existe avec son `.gitkeep`
- [X] (K) Créer `app/views/admin/layout.php` : squelette Bootstrap simple avec navbar (Produits, Catégories), CSS `/assets/css/bootstrap.min.css`
- [X] (K) Créer `layout.php`, `partials/header.php`, `partials/footer.php` à partir de `index.html`
- [X] (K) Créer `home.php` (bannière, sections)
- [X] (K) Écrire dans `app/helpers_admin.php` la fonction `page_admin($vue, $donnees, $titre)` : même principe que `page()` mais avec `admin/layout`
- [X] (K) Livrer `page_admin()` rapidement : Christian en a besoin pour le CRUD des catégories
- [X] (K) Commit `[etape-0] ...`, fusion dans `main`
- [X] (K) Journal : section 3 (entrée de séance), section 5 si problème

## Étape 1 — Schéma de la base (appui)

- [ ] (C+K) Valider ensemble le schéma des 3 tables : `categorie`, `produit`, `photo_produit` (id, produit_id, fichier)
- [ ] (K) Relire le `sql/schema.sql` de Christian et vérifier les clés étrangères, surtout `photo_produit.produit_id`
- [ ] (K) Journal : section 3

## Étape 2 — Données de test (appui)

- [ ] (K) Une fois `shop.db` fourni par Christian, vérifier avec `sqlite3 data/shop.db "SELECT * FROM produit;"`
- [ ] (K) Proposer à Christian quelques lignes de test pour `photo_produit` (plusieurs photos par produit) à inclure dans `schema.sql`
- [ ] (K) Journal : section 3

## Étape 4 — Backoffice : ajout et liste

Fichiers : `app/models/admin_produit.php`, `app/routes_admin_produits.php`, `app/views/admin/produits/`. À commencer quand Christian a fusionné les étapes 0 à 2.

- [ ] (K) `tous_les_produits()` : tous les produits avec le nom de leur catégorie (requête préparée si paramètre)
- [ ] (K) `GET /admin/produits` : tableau (id, nom, prix, catégorie)
- [ ] (K) `GET /admin/produits/ajout` : formulaire (nom, prix, description, note, catégorie, photo) avec `enctype="multipart/form-data"`
- [ ] (K) `ajouter_produit(...)` dans le modèle
- [ ] (K) `POST /admin/produits/ajout` : insertion + `move_uploaded_file()` vers `public/uploads/` sous un nom unique
- [ ] (K) Redirection vers la liste avec `Flight::redirect('/admin/produits')`
- [ ] (K) `htmlspecialchars` sur tous les textes affichés
- [ ] (K) Commit `[etape-4] ...`, fusion dans `main`
- [ ] (K) Journal : sections 3, 4, 5

## Étape 5 — Backoffice : modification

- [ ] (K) Lien ou icône « modifier » sur chaque ligne de la liste
- [ ] (K) `GET /admin/produits/@id/modifier` : même vue de formulaire que l'ajout, préremplie (une seule vue pour les deux cas)
- [ ] (K) `POST /admin/produits/@id/modifier` : `UPDATE` avec requête préparée, puis redirection
- [ ] (K) Commit `[etape-5] ...`, fusion dans `main`
- [ ] (K) Journal : sections 3, 4, 5

## Étape 6 — Backoffice : suppression et photos multiples

- [ ] (K) Lien ou icône « supprimer » avec `confirm()` en JavaScript
- [ ] (K) Suppression par requête POST uniquement (jamais en GET)
- [ ] (K) Formulaire : `<input type="file" name="photos[]" multiple>`
- [ ] (K) Enregistrer chaque photo dans `photo_produit` + fichier dans `public/uploads/` sous un nom unique
- [ ] (K) À la suppression d'un produit : supprimer ses lignes `photo_produit` et ses fichiers dans `public/uploads/`
- [ ] (K) Écrire `photos_du_produit($id)` et **prévenir Christian** pour la fiche produit (étape 3)
- [ ] (K) Commit `[etape-6] ...`, fusion dans `main`
- [ ] (K) Journal : sections 3, 4, 5

## Étape 7 — Validations des produits (le CRUD des catégories est à Christian)

- [ ] (K) Nom obligatoire
- [ ] (K) Prix numérique (`is_numeric`) et supérieur à 0
- [ ] (K) 2 photos minimum obligatoires
- [ ] (K) En cas d'erreur : réafficher le formulaire avec les messages et les valeurs déjà saisies
- [ ] (K) Aucune donnée enregistrée (ni ligne ni fichier) si une erreur est détectée
- [ ] (K) Mêmes validations à l'ajout et à la modification
- [ ] (K) Commit `[etape-7] ...`, fusion dans `main`
- [ ] (K) Journal : sections 3, 4, 5

---

## Rendu

- [ ] (C+K) Relecture croisée du code de l'autre (requêtes préparées, échappement, organisation)
- [ ] (C+K) Tester sur un clone neuf : `composer install` puis `php -S localhost:8000 -t public`
- [ ] (C+K) Tester les deux parcours : boutique (accueil, catégorie, fiche) et backoffice (produits, catégories)
- [ ] (K) Section 3 du journal : mes entrées de séance (une par séance)
- [ ] (K) Section 4 : tous mes prompts, avec utilisation, vérification et explication avec mes mots (si je n'ai utilisé aucune IA, l'écrire clairement)
- [ ] (K) Section 5 : mes difficultés avec le message d'erreur exact
- [ ] (K) Section 6 : mes commits et ma part (à accorder avec Christian), répondre aux 4 questions (colonne étudiant 2, 3 lignes maximum)
- [ ] (C+K) Section 7 : auto-évaluation, remplie ensemble
- [ ] (K) Vérifier que tous mes commits sont à mon nom (`git shortlog -sne --all`)
