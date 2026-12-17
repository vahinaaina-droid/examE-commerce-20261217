# Journal de travail : TD E-commerce FlightPHP, partie 1 (site public)

> Fichier à remplir **pendant** le TD (et non à la fin) et à rendre à la racine du dépôt Git, sous le nom `JOURNAL-DE-TRAVAIL-partie1.md`. La partie 2 aura son propre journal.
> Chaque ligne doit permettre d'identifier **qui** a fait **quoi**, **quand**, avec **quel commit** et **quel prompt**.
> Supprimer les lignes d'exemple (marquées *Exemple*) avant le rendu.

---

## 1. Identification

| Champ | Valeur |
|---|---|
| Promotion / groupe | DSP6 / 4947-5018 |
| Date du TD | 17/12/2026 |
| Dépôt Git (URL) | https://github.com/vahinaaina-droid/examE-commerce-20261217.git |
| Branche rendue | `main` |
| Dernier commit rendu (hash) | |
| Lien vers le dépôt public ou accès donné à l'enseignant | |

### Membres du groupe

| N° | Nom | Prénom | Numéro d'étudiant | E-mail | Identifiant Git (pseudo et e-mail des commits) |
|---|---|---|---|---|---|
| 1 | RAHAMISON |Raitra Lahatriniavo | 4947 | rrahamison@gmail.com |raitra08 rrahamison@gmail.com|
| 2 | AINA NIRINA| Ny Antsa Vahina| 5018| vahinaainanirina@gmail.com| vahinaaina-droid  vahinaainanirina@gmail.com|

> L'identifiant Git doit correspondre aux auteurs des commits (`git config user.name` et `git config user.email`). Chaque membre fait ses propres commits depuis son compte.

---

## 2. Répartition des tâches

Une ligne par étape de la partie 1 (étapes 0 à 3). Le statut prend l'une des valeurs : `à faire`, `en cours`, `terminé`, `non fait`.

| Étape | Tâche | Responsable principal | Aide apportée par | Statut | Commits (hash courts) |
|---|---|---|---|---|---|
| 0 | Installation FlightPHP, layout, header, footer, extraction du CSS (`style.css`), chemins `/assets/images` | Vahina | Raitra | `terminé` | |
| 1 | Table `categorie`, menu, bande, vignettes et footer issus de la base | Raitra | Vahina |`en cours`| etape1|
| 2 | Table `produit`, page `/produits` et filtre par catégorie, nouveautés de l'accueil | Raitra | Vahina + chatGpt | `terminé` | |
| 3 | Fiche produit dynamique (prix, quantité et total), produits similaires | Vahina |Raitra | `terminé` |  etape3+description |

---

## 3. Journal chronologique

Une entrée par séance de travail et par personne. Écrire l'entrée au moment du travail.

| Date | Début | Fin | Auteur | Étape | Travail réalisé | Fichiers touchés | Commit(s) | Résultat (OK, partiel, bloqué) |
|---|---|---|---|---|---|---|---|---|
| *Exemple* 17/12/2026 | 08:30 | 09:10 | Prénom NOM | 1 | Création de `categorie`, fonction `liste_categories()`, menu et vignettes de l'accueil en boucle | `sql/schema.sql`, `app/models/categorie.php`, `app/views/partials/header.php`, `app/views/home.php` | `a1b2c3d` | OK |
|17/12/2026 | 09:14| 10:20| AINA NIRINA Ny Antsa Vahina | 0 | Installation FlightPHP, layout, header, footer, extraction du CSS (`style.css`), chemins `/assets/images` |`app/views/partials/header.php`, `app/views/partials/footer.php`,`app/views/acceuil.php`,`app/views/fiche.php`,`app/views/layout.php`| | OK |
|17/12/2026 | 10:12| 12:18| AHAMISON Raitra Lahatriniavo | 2 | Table `produit`, page `/produits` et filtre par catégorie, nouveautés de l'accueil|`app/models/ProduitModel.php`, `app/views/produits.php`,`app/views/fiche.php`| | OK |
| | | | | | | | | |

---

## 4. Journal des prompts (usage d'une IA)

Tout prompt envoyé à une IA (ChatGPT, Claude, Copilot, Gemini, etc.) est consigné ici, y compris les questions courtes. Le prompt est copié **tel quel**. Si aucune IA n'a été utilisée, l'écrire clairement : « Aucune IA utilisée ».

Un bloc par prompt. Copier le modèle.

### Prompt n° 1

- **Date et heure :** 17/12/2026  11:15
- **Auteur :** Raitra Lahatriniavo RAHAMISON
- **Outil et modèle :** ChatGPT
- **Étape concernée :** 2
- **Objectif visé :** connaître la signification de l'erreur

**Prompt envoyé :**

```text
#0 /home/raitra/ExamenPart1/examE-commerce-20261217/ecommerce/vendor/flightphp/core/flight/Flight.php(122): flight\Engine->__call('db', Array) #1 /home/raitra/ExamenPart1/examE-commerce-20261217/ecommerce/public/index.php(28): Flight::__callStatic('db', Array) #2 /home/raitra/ExamenPart1/examE-commerce-20261217/ecommerce/vendor/flightphp/core/flight/core/Dispatcher.php(320): {closure}() #3 /home/raitra/ExamenPart1/examE-commerce-20261217/ecommerce/vendor/flightphp/core/flight/Engine.php(659): flight\core\Dispatcher->execute(Object(Closure), Array) #4 /home/raitra/ExamenPart1/examE-commerce-20261217/ecommerce/vendor/flightphp/core/flight/core/FilteredCallable.php(52): flight\Engine->_start() #5 /home/raitra/ExamenPart1/examE-commerce-20261217/ecommerce/vendor/flightphp/core/flight/core/Dispatcher.php(105): flight\core\FilteredCallable->__invoke() #6 /home/raitra/ExamenPart1/examE-commerce-20261217/ecommerce/vendor/flightphp/core/flight/Engine.php(149): flight\core\Dispatcher->run('start', Array) #7 /home/raitra/ExamenPart1/examE-commerce-20261217/ecommerce/vendor/flightphp/core/flight/Flight.php(122): flight\Engine->__call('start', Array) #8 /home/raitra/ExamenPart1/examE-commerce-20261217/ecommerce/public/index.php(42): Flight::__callStatic('start', Array) #9 {main}
je ne comprends pas
```

**Réponse de l'IA (résumé en 2 à 5 lignes) :**

> ...L'erreur indique que tu utilises encore Flight::db() quelque part dans ton index.php.

**Utilisation de la réponse :** `utilisée telle quelle` / `utilisée après modification` / `rejetée`

- **Modifications faites par l'étudiant et raison :**Flight::get('db') parce que ma façon d'écrire était fausse
- **Vérification :** comment la réponse a été testée (exécution, comparaison avec la page correspondante de `template/version-A` dans le navigateur, lecture du code)
- **Fichier(s) et commit concernés :**
- **Explication personnelle :** en fait ,le code permet de récupérer les produits enregistrés dans la base de données SQLite grâce au modèle ProduitModel, puis de les transmettre à la vue pour les afficher sur la page Produits. Chaque produit affiche son image, son nom et son prix récupérés directement depuis la base de données.

### Prompt n° 2

- **Date et heure :** 27/12/2026 10:44
- **Auteur :** Vahina AINA NIRINA
- **Outil et modèle :** ChatGPT
- **Étape concernée :** 0
- **Objectif visé :** comprendre l'erreur dans le terminal

**Prompt envoyé :**

```text
autoload.php' (include_path='.:/usr/share/php') in /home/itu/S3/web-git/TD-partie-1/projet/examE-commerce-20261217/ecommerce/public/index.php:2
Stack trace:
#0 {main}
  thrown in /home/itu/S3/web-git/TD-partie-1/projet/examE-commerce-20261217/ecommerce/public/index.php on line 2
```

**Réponse de l'IA (résumé) :**

> L'erreur indique que PHP n'arrive pas à trouver le fichier autoload.php appelé à la ligne 2 de ton fichier public/index.php.

**Utilisation de la réponse :**il manquais le fichier vendor dans le dossier

- **Modifications faites par l'étudiant et raison :**copie du fichier vendor dans le projet, il manquais le fichier vendor dans le projet
- **Vérification :**taper ls dans le terminal pour lister les fichier present et rafraichir la page
- **Fichier(s) et commit concernés :**
- **Explication personnelle :**Le projet manquais un fichier qui permettait au projet d'utiliser le flight

*(ajouter autant de blocs que nécessaire)*

### Récapitulatif des prompts

| N° | Auteur | Étape | Utilisation (telle quelle, modifiée, rejetée) | Commit |
|---|---|---|---|---|
| 1 | E1 | 2 | correction de l'ecriture de Flight::db | |
| 2 | E2 | 0 | copie du fichier vendor apres comprehension | |

---

## 5. Difficultés rencontrées

| Date | Auteur | Étape | Problème (message d'erreur exact) | Cause trouvée | Solution appliquée | Source utilisée (cours, documentation, IA, camarade) |
|---|---|---|---|---|---|---|
| 2026/12/17 | E1 | 0 | Transformation des fichier en view et mettre tou style dans le fichier style.css | | | |
---

## 6. Contribution et compréhension

### Contribution de chaque membre

Coller ici le résultat de la commande suivante, exécutée à la fin du TD :

```text
git shortlog -sne --all
```

| Membre | Nombre de commits | Part estimée du travail (%) | Parties réalisées |
|---|---|---|---|
| E1 | | 50 | 0 - 3 (etape 3 pas complet ) |
| E2 | | 50 | 2 |

### Questions de compréhension (réponses individuelles, 3 lignes maximum)

| Question | Réponse de l'étudiant 1 | Réponse de l'étudiant 2 |
|---|---|---|
| Pourquoi les chemins `assets/images/...` du template ont-ils été remplacés par `/assets/images/...` ? | | Car assets se trouve dans le dossier public et il faut entrer a l'interieur du dossier ouis image |
| Pourquoi les styles écrits en ligne dans les pages du template ont-ils été regroupés dans `style.css` avec des variables CSS ? | | pour separer le style du contenu |
| Pourquoi utilise-t-on une requête préparée au lieu de concaténer l'identifiant dans le SQL ? | | |
| Quelle partie du code a été la plus difficile à écrire, et pourquoi ? | | dans produit.php, car elle contenait le plus d css |

---

## 7. Auto-évaluation

| Étape | Terminé (oui, partiel, non) | Reste à faire ou limites connues |
|---|---|---|
| 0 | | |
| 1 | | |
| 2 | | |
| 3 | | |

---

## 8. Liste de contrôle avant rendu

- [x] Le dépôt est accessible à l'enseignant (public ou accès accordé)
- [x] Le lien du dépôt et le hash du dernier commit sont renseignés (section 1)
- [x] Tous les membres ont des commits à leur nom
- [x] Les messages de commit suivent le format `[etape-N] description courte`
- [x] Le fichier `sql/schema.sql` crée la base et insère des données de test (catégories et produits)
- [x] Le projet démarre avec `composer install` puis `php -S localhost:8000 -t public`
- [x] Les pages d'accueil, de liste et de fiche sont fidèles à `index.html`, `products.html` et `single-product.html` (couleurs, polices, images)
- [x] Les chemins des images et des feuilles CSS commencent par `/` et les styles sont dans `public/assets/css/`
- [x] Les sections 2, 3, 4 et 6 sont remplies
- [x] Chaque prompt IA figure dans la section 4, avec son auteur
- [x] Les lignes d'exemple ont été supprimées