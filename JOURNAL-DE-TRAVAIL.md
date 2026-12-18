# Journal de travail : TD E-commerce FlightPHP

> Fichier à remplir **pendant** le TD (et non à la fin) et à rendre à la racine du dépôt Git, sous le nom `JOURNAL-DE-TRAVAIL.md`.
> Chaque ligne doit permettre d'identifier **qui** a fait **quoi**, **quand**, avec **quel commit** et **quel prompt**.
> Supprimer les lignes d'exemple (marquées *Exemple*) avant le rendu.

---

## 1. Identification

| Champ | Valeur |
|---|---|
| Promotion / groupe | P19 / B |
| Date du TD | 15-12.2026 |
| Dépôt Git (URL) | https://github.com/karlrajery/TD-ecommerce-etudiant |
| Branche rendue | `main` |
| Dernier commit rendu (hash) | |
| Lien vers le dépôt public ou accès donné à l'enseignant | https://github.com/karlrajery/TD-ecommerce-etudiant|

### Membres du groupe

| N° | Nom | Prénom | Numéro d'étudiant | E-mail | Identifiant Git (pseudo et e-mail des commits) |
|---|---|---|---|---|---|
| 1 | MAMISOA | Christian Franck | ETU004763 | mamisoachristianfranck@gmail.com | Christian4763 |
| 2 | RAJERY |Karl Michaël Théodore| ETU004720 |rajerykarlmichaeltheodore557@gmail.com |Karl Rajery |

> L'identifiant Git doit correspondre aux auteurs des commits (`git config user.name` et `git config user.email`). Chaque membre fait ses propres commits depuis son compte.

---

## 2. Répartition des tâches

Une ligne par étape du sujet. Le statut prend l'une des valeurs : `à faire`, `en cours`, `terminé`, `non fait`.

| Étape | Tâche | Responsable principal | Aide apportée par | Statut | Commits (hash courts) |
|---|---|---|---|---|---|
| 0 | Installation FlightPHP, layout, header, footer, chemins `/assets` | Christian | Karl | en cours | |
| 1 | Table `categorie`, menu issu de la base | Christian | Karl | à faire | |
| 2 | Table `produit`, liste des produits d'une catégorie | Christian | | à faire | |
| 3 | Fiche produit | Christian | Karl | à faire | |
| 4 | Backoffice : ajout et liste | Karl | Christian | à faire | |
| 5 | Backoffice : modification | Karl | | à faire | |
| 6 | Backoffice : suppression, photos multiples | Karl | | à faire | |
| 7 | CRUD catégorie, validations | Christian (CRUD catégorie) et Karl (validations) | Karl (CRUD) et Christian (validations) | à faire | |

---

## 3. Journal chronologique

Une entrée par séance de travail et par personne. Écrire l'entrée au moment du travail.

| Date | Début | Fin | Auteur | Étape | Travail réalisé | Fichiers touchés | Commit(s) | Résultat (OK, partiel, bloqué) |
|---|---|---|---|---|---|---|---|---|
| *Exemple* 15/12/2026 | 08:30 | 09:10 | Prénom NOM | 1 | Création de `categorie`, fonction `liste_categories()`, menu en boucle | `sql/schema.sql`, `app/models/categorie.php`, `app/views/partials/header.php` | `a1b2c3d` | OK |
|15/12/2026 | 15:10 | 15:43 | Christian MAMISOA | 0 | Mise en place de `FlightPHP` | `app/*` , `public/*` , `vendor/*` , `composer.json` , `composer.lock` , `JOURNAL-DE-TRAVAIL.md` , `TODO-Christian.md` , `TODO-Karl.md`|`7ee941b` | OK |
|15/12/2026 | 15:50 | 16:25 | Karl RAJERY | 0 | Mise en place de `FlightPHP` | `app/*` , `public/*`, `JOURNAL-DE-TRAVAIL.md` , `TODO-Christian.md` , `TODO-Karl.md`|`5435538` | OK |
|18/12/2026 | 08:45 | 08:50 | Karl RAJERY | 0 | Mise en place de `FlightPHP` | `app/views/admin/layout.php`, `JOURNAL-DE-TRAVAIL.md` , `TODO-Karl.md`|`2e37f67` | OK |
|18/12/2026 | 09:00 | 09:10 | Christian MAMISOA & Karl RAJERY | 1 | Planification du schema de la base | `JOURNAL-DE-TRAVAIL`, `TODO-Christian.md` |  | OK |
|18/12/2026 | 09:10 | 09:15 | Christian MAMISOA | 1 | Ecriture du schema | `schema.sql`, `shop.db` | `8a4f5df`| OK |
|18/12/2026 | 09:35 | 09:42 | Christian MAMISOA | 1 | Ajout de la base au web | `helper.php`, `categories.php`, `index.php` | `8a4f5df` | OK |
|18/12/2026 | 10:35 | 11:21 | Karl | 1 | Ajout de la base au web | `JOURNAL-DE-TRAVAIL.md` , `TODO-Karl.md` | | OK |
---

## 4. Journal des prompts (usage d'une IA)

Tout prompt envoyé à une IA (ChatGPT, Claude, Copilot, Gemini, etc.) est consigné ici, y compris les questions courtes. Le prompt est copié **tel quel**. Si aucune IA n'a été utilisée, l'écrire clairement : « Aucune IA utilisée ».

Un bloc par prompt. Copier le modèle.


### Prompt n° 1

- **Date et heure :** 15/12/2026 (15:13)
- **Auteur :** Christian
- **Outil et modèle :** Claude Sonnet 5.5
- **Étape concernée :** Toutes (organisation du travail et du journal)
- **Objectif visé :** Adapter le TODO au journal de travail, le séparer en deux (un par membre) et compléter le journal sans en modifier la structure (le fichier JOURNAL-DE-TRAVAIL.md était joint au message)

**Prompt envoyé :**

```text
voici le journal de travail, adapte notre todo et separe le en 2, ma partie et celle de Karl, et ne modifie en aucun cas le journal mais complete juste
```

**Réponse de l'IA (résumé) :**

> Claude a produit TODO-Christian.md et TODO-Karl.md, organisés par étapes du journal (0 à 7), avec les règles de commit et de journal, et a complété une copie du journal (identités, répartition des tâches, prompts de Christian).

**Utilisation de la réponse :**

- **Modifications faites par l'étudiant et raison :**
- **Vérification :** Lecture des TODO
- **Fichier(s) et commit concernés :** 
    <u>Fichiers</u>: JOURNAL-DE-TRAVAIL.md, TODO-Christian.md, TODO-Karl.md
    <u>Commit</u>: initialisatiojn & installation & structure
- **Explication personnelle :**

### Prompt n° 2

- **Date et heure :** 18/12/2026 (09:12)
- **Auteur :** Christian
- **Outil et modèle :** Claude Sonnet 5.5
- **Étape concernée :** 1
- **Objectif visé :** Obtenir le schéma de la base SQLite (sql/schema.sql) avec des données de test, et le fichier data/shop.db généré à partir de ce schéma

**Prompt envoyé :**

```text
    passons a l'ecriture de schema.sql selon le plan que je t'ai donne
```

**Réponse de l'IA (résumé) :**

> Claude a écrit sql/schema.sql avec trois tables : categorie, produit (prix > 0, note de 1 à 5, clé étrangère vers categorie) et photo_produit (clé étrangère vers produit, suppression en cascade). Le script contient des DROP TABLE IF EXISTS, deux index et des données de test : 3 catégories et 9 produits repris du template. Claude a aussi généré data/shop.db et testé les contraintes. Il a signalé que PRAGMA foreign_keys = ON n'est pas activé dans la connexion PDO de public/index.php.

**Utilisation de la réponse :**

- **Modifications faites par l'étudiant et raison :**
- **Vérification :** 
- **Fichier(s) et commit concernés :** `sql/schema.sql`, `data/shop.db`
- **Explication personnelle :** 

*(ajouter autant de blocs que nécessaire)*

### Récapitulatif des prompts

| N° | Auteur | Étape | Utilisation (tell quelle, modifiée, rejetée) | Commit |
|---|---|---|---|---|
| 1 | Christian | 0 à 7 (planification) | telle quelle | |
| 2 | Christian | 1 et 2 | telle quelle | |
---

## 5. Difficultés rencontrées

| Date | Auteur | Étape | Problème (message d'erreur exact) | Cause trouvée | Solution appliquée | Source utilisée (cours, documentation, IA, camarade) |
|---|---|---|---|---|---|---|
| | | | | | | |

---

## 6. Contribution et compréhension

### Contribution de chaque membre

Coller ici le résultat de la commande suivante, exécutée à la fin du TD :

```text
git shortlog -sne --all
```

| Membre | Nombre de commits | Part estimée du travail (%) | Parties réalisées |
|---|---|---|---|
| | | | |
| | | | |

### Questions de compréhension (réponses individuelles, 3 lignes maximum)

| Question | Réponse de l'étudiant 1 | Réponse de l'étudiant 2 |
|---|---|---|
| Pourquoi les chemins `assets/...` du template ont-ils été remplacés par `/assets/...` ? | | |
| Pourquoi utilise-t-on une requête préparée au lieu de concaténer l'identifiant dans le SQL ? | | |
| Pourquoi la suppression d'un produit passe-t-elle par POST et non par un lien simple ? | | |
| Quelle partie du code a été la plus difficile à écrire, et pourquoi ? | | |

---

## 7. Auto-évaluation

| Étape | Terminé (oui, partiel, non) | Reste à faire ou limites connues |
|---|---|---|
| 0 | | |
| 1 | | |
| 2 | | |
| 3 | | |
| 4 | | |
| 5 | | |
| 6 | | |
| 7 | | |

---

## 8. Liste de contrôle avant rendu

- [ ] Le dépôt est accessible à l'enseignant (public ou accès accordé)
- [ ] Le lien du dépôt et le hash du dernier commit sont renseignés (section 1)
- [ ] Tous les membres ont des commits à leur nom
- [ ] Les messages de commit suivent le format `[etape-N] description courte`
- [ ] Le fichier `sql/schema.sql` crée la base et insère des données de test
- [ ] Le projet démarre avec `composer install` puis `php -S localhost:8000 -t public`
- [ ] Les sections 2, 3, 4 et 6 sont remplies
- [ ] Chaque prompt IA figure dans la section 4, avec son auteur
- [ ] Les lignes d'exemple ont été supprimées

