# Réponses aux exercices WishFlix

---

## Séance 1 — Enquête dans l'architecture

### Palier 1 — Observer (ouvrir et lire)

#### Question 1
- **Question** : Ouvrez `routes/web.php`. Quelle URL est définie ? Que retourne-t-elle ? Quel fichier (chemin complet) contient cette vue ?
- **Réponse** :
  - URL définie : `/` (la racine du site).
  - Ce qu'elle retourne : elle renvoie la vue nommée `'home'` (via l'appel `view('home')` du contrôleur `GameController::class, 'index'`).
  - Chemin complet du fichier de vue : `resources/views/home.blade.php`.
- **Méthode** : Fichier `routes/web.php` ouvert et lu.

#### Question 2
- **Question** : Ouvrez `.env`. Notez les valeurs de `APP_ENV`, `DB_CONNECTION` et `SESSION_DRIVER`.
- **Réponse** :
  - `APP_ENV=local`
  - `DB_CONNECTION=mariadb`
  - `SESSION_DRIVER=database`
- **Méthode** : Fichier `.env` ouvert à la racine du projet.

#### Question 3
- **Question** : Ouvrez `compose.yaml`. Listez les services définis. Lequel sert la page `http://localhost` ? Sur quel port de votre machine la base de données est-elle exposée ?
- **Réponse** :
  - Services définis : `laravel.test`, `mariadb`, `redis`.
  - Service servant `http://localhost` : `laravel.test` (mappé sur le port 80 de la machine hôte : `'${APP_PORT:-80}:80'`).
  - Port d'exposition de la base de données MariaDB : port `3306` de la machine (`'${FORWARD_DB_PORT:-3306}:3306'`).
- **Méthode** : Fichier `compose.yaml` ouvert et inspection des sections `services` et de leurs directives `ports`.

#### Question 4
- **Question** : Combien de fichiers y a-t-il dans `database/migrations/` ? Quelles tables créent-ils ? Vérifiez qu'ils ont bien été exécutés avec `./vendor/bin/sail artisan migrate:status`.
- **Réponse** :
  - Initialement 3 fichiers de migrations de base :
    1. `0001_01_01_000000_create_users_table.php` : crée les tables `users`, `password_reset_tokens` et `sessions`.
    2. `0001_01_01_000001_create_cache_table.php` : crée les tables `cache` et `cache_locks`.
    3. `0001_01_01_000002_create_jobs_table.php` : crée les tables `jobs`, `job_batches` et `failed_jobs`.
  - Vérification : exécution de `./vendor/bin/sail artisan migrate:status` affichant l'état `Ran` pour chacune.
- **Méthode** : Dossier `database/migrations/` inspecté et commande `artisan migrate:status`.

---

### Palier 2 — Relier (suivre le fil entre deux fichiers)

#### Question 5
- **Question** : Dans `public/index.php`, quel est le premier fichier chargé par `require` ? À quel dossier appartient-il et qui a généré ce dossier ?
- **Réponse** :
  - Premier fichier chargé : `__DIR__.'/../vendor/autoload.php'`.
  - Dossier d'appartenance : `vendor/`.
  - Générateur du dossier : Composer (l'outil de gestion des dépendances PHP lors de l'exécution de `composer install`).
- **Méthode** : Fichier `public/index.php` ouvert, ligne 14.

#### Question 6
- **Question** : Ouvrez `bootstrap/app.php`. Quels fichiers de routes y sont déclarés ? Une URL de « santé » (*health*) y est aussi configurée : laquelle ? Visitez-la dans votre navigateur.
- **Réponse** :
  - Fichiers de routes déclarés dans `withRouting(...)` :
    - `web: __DIR__.'/../routes/web.php'`
    - `commands: __DIR__.'/../routes/console.php'`
  - URL de santé configurée : `health: '/up'` (accessible via `http://localhost/up`).
- **Méthode** : Fichier `bootstrap/app.php` ouvert et consultation de l'appel `Application::configure()->withRouting(...)`.

#### Question 7
- **Question** : Exécutez `./vendor/bin/sail artisan route:list`. Combien de routes existent ? Retrouvez-vous l'URL de la question 6 ?
- **Réponse** :
  - Les routes déclarées apparaissent dans la liste : `GET /`, `GET /game/{id}`, `GET /wishlist`, `GET /login`, ainsi que la route `GET /up` configurée pour le health check.
  - L'URL `/up` de la question 6 y est bien présente.
- **Méthode** : Commande `./vendor/bin/sail artisan route:list` exécutée dans le conteneur.

#### Question 8
- **Question** : Dans `config/app.php`, trouvez la ligne qui définit `'name'`. Quelle fonction est utilisée pour lire la valeur ? Que se passerait-il si `APP_NAME` était absent du `.env` ?
- **Réponse** :
  - Ligne : `'name' => env('APP_NAME', 'Laravel')`.
  - Fonction utilisée : `env($key, $default)`.
  - Si `APP_NAME` était absent du `.env` : la fonction `env()` retournerait sa valeur par défaut, c'est-à-dire `'Laravel'`.
- **Méthode** : Fichier `config/app.php` ouvert à la clé `'name'`.

---

### Palier 3 — Raisonner (expliquer un choix du framework)

#### Question 9
- **Question** : `app/Models/` contient un seul modèle. Lequel ? À quelle table de la base correspond-il ? Comment Laravel fait-il le lien entre le nom de la classe et le nom de la table ?
- **Réponse** :
  - Modèle : `User` (`app/Models/User.php`).
  - Table correspondante : `users`.
  - Lien : Laravel utilise sa convention Eloquent : le nom de la classe en PascalCase singulier (`User`) est converti en snake_case au pluriel (`users`) via la méthode `getTable()` qui exécute `Str::snake(Str::pluralStudly(class_basename($this)))`.
- **Méthode** : Examen de `app/Models/` et lecture de la documentation Eloquent / `Model::getTable()`.

#### Question 10
- **Question** : `app/Http/Controllers/` contient un fichier. Est-il utilisé par la route `/` ? Si non, comment la route produit-elle quand même une réponse ?
- **Réponse** :
  - Le contrôleur présent à l'installation est `Controller.php` (classe de base abstraite).
  - Il n'était pas utilisé directement par la route `/` initiale : celle-ci utilisait une fonction anonyme (closure) `function () { return view('welcome'); }`.
  - Ensuite, la route `/` a été reliée à `[GameController::class, 'index']`.
- **Méthode** : Examen de `routes/web.php` et `app/Http/Controllers/`.

#### Question 11
- **Question** : Ouvrez `.gitignore`. Pourquoi `.env` y figure-t-il alors que `.env.example` n'y figure pas ? Pourquoi `vendor/` y figure-t-il ? Quelle commande un collègue devra-t-il lancer après avoir cloné votre dépôt pour reconstituer ce dossier ?
- **Réponse** :
  - `.env` contient des secrets, des mots de passe de base de données, des tokens d'API et la clé d'application `APP_KEY` propres à l'environnement local : il ne doit jamais être committé pour des raisons de sécurité.
  - `.env.example` sert de modèle public partageable sans aucune donnée sensible.
  - `vendor/` contient des milliers de dépendances tierces lourdes gérées par un gestionnaire de paquets ; il n'a pas sa place dans Git.
  - Un collègue devra lancer `composer install` (ou `./vendor/bin/sail composer install`) pour réinstaller l'intégralité du dossier `vendor/` à partir de `composer.lock`.
- **Méthode** : Examen de `.gitignore`.

#### Question 12
- **Question** : Le dossier `public/` est le seul exposé au serveur web. Quel problème de sécurité cela évite-t-il par rapport à un projet PHP « from scratch » où tous les fichiers sont à la racine du site ?
- **Réponse** :
  - En définissant `public/` comme DocumentRoot, le serveur web ne peut servir directement que les fichiers situés dans `public/` (fichiers statiques compilés, images, robots.txt, index.php).
  - Cela empêche un visiteur d'accéder directement via une URL à des fichiers critiques comme `.env`, `compose.yaml`, les fichiers de configuration dans `config/`, les scripts d'administration, les migrations ou les logs dans `storage/logs/`.
- **Méthode** : Analyse de la structure HTTP et de la configuration serveur web Nginx/Apache.

---

### Bonus Séance 1 — Commandes Artisan

1. **Vider un cache et vérifier l'état des migrations** :
   - Vider un cache : `php artisan cache:clear` (ou `php artisan optimize:clear` pour tous les caches).
   - Indiquer l'état des migrations : `php artisan migrate:status`.
2. **Options de `make:controller --help`** :
   - Les options `--model=ModelName` (lie un modèle Eloquent), `--resource` (génère les 7 méthodes CRUD), `--requests` (génère les FormRequests pour authorize/validate).
3. **Tinker pour lire `APP_NAME`** :
   - Commande : `config('app.name')` dans la console Tinker.

---

## Séance 3 — Sous le capot

### C1 — Comment `Game` devine sa table

#### Question 1
- **Question** : Le `??` de `getTable`.
- **Chemin suivi** : `vendor/laravel/framework/src/Illuminate/Database/Eloquent/Model.php` → méthode `getTable()`.
- **Ligne de retour** :
  ```php
  return $this->table ?? Str::snake(Str::pluralStudly(class_basename($this)));
  ```
- **Explication** : L'opérateur `??` teste si la propriété `$table` est définie et non nulle sur l'instance du modèle. Si le développeur a écrit `protected $table = '...';`, cette valeur est retournée immédiatement. Sinon (cas par défaut), Laravel calcule dynamiquement le nom selon sa convention.

#### Question 2
- **Question** : Les trois étapes du calcul.
- **Chemin suivi** : Test dans Artisan Tinker avec le modèle `App\Models\Game`.
- **Résultats des étapes** :
  1. `class_basename(App\Models\Game::class)` → renvoie `"Game"` (extrait le nom court de la classe sans son namespace).
  2. `\Illuminate\Support\Str::pluralStudly('Game')` → renvoie `"Games"` (met le mot au pluriel en conservant la casse StudlyCaps).
  3. `\Illuminate\Support\Str::snake('Games')` → renvoie `"games"` (convertit les majuscules en minuscules précédées d'un tiret bas).
  - Résultat complet `(new App\Models\Game)->getTable()` → `"games"`.

#### Question 3
- **Question** : Prédiction sur papier pour `GameReview`.
- **Prédiction** : `game_reviews`.
- **Vérification** :
  1. `class_basename` → `"GameReview"`
  2. `pluralStudly` → `"GameReviews"`
  3. `snake` → `"game_reviews"`
  Le nom de table déduit est exactement `game_reviews`.

#### Question 4
- **Question** : Forcer un autre nom de table.
- **Chemin suivi** : `Model.php` (analyse de la propriété `$table`).
- **Ligne à écrire dans le modèle** :
  ```php
  protected $table = 'nom_de_la_table';
  ```

---

### C2 — Comment `belongsToMany` devine la table pivot

#### Question 5
- **Question** : Où le nom de la pivot est choisi quand `$table` est `null`.
- **Chemin suivi** : `vendor/laravel/framework/src/Illuminate/Database/Eloquent/Concerns/HasRelationships.php` → méthode `belongsToMany`.
- **Réponse** : Lorsque `is_null($table)`, Laravel appelle la méthode `$this->joiningTable($related, $instance)`.

#### Question 6
- **Question** : Lire le commentaire du framework et les segments de `joiningTable`.
- **Chemin suivi** : `HasRelationships.php` → méthode `joiningTable($related, $instance = null)`.
- **Commentaire du framework** :
  > *"The joining table name, by convention, is simply the snake cased models sorted alphabetically and concatenated with an underscore..."*
- **Segments empilés** : Pour `Game::platforms()`, les deux segments sont `'game'` (modèle courant via `$this->joiningTableSegment()`) et `'platform'` (modèle lié via `joiningTableSegment()` sur l'instance de `Platform`).

#### Question 7
- **Question** : Le tri et l'assemblage.
- **Chemin suivi** : `HasRelationships.php` → lignes `sort($segments); return strtolower(implode('_', $segments));`.
- **Réponse** :
  - `sort($segments)` trie le tableau de chaînes dans l'ordre alphabétique standard.
  - `strtolower(implode('_', $segments))` joint les segments triés avec un séparateur `_` et s'assure que tout est en minuscules.

#### Question 8
- **Question** : L'autre côté de la relation (`Platform::games()`).
- **Réponse** :
  - Avant le tri : `$segments` vaut `['platform', 'game']`.
  - Après `sort($segments)` : `$segments` devient `['game', 'platform']`.
  - Ce tri alphabétique est indispensable car il garantit que les deux modèles, quel que soit celui depuis lequel la relation est invoquée, aboutissent de manière déterministe et symétrique au même nom de table pivot (`game_platform`).

#### Question 9
- **Question** : Vérifier dans Tinker.
- **Commande** : `(new App\Models\Game)->joiningTable(App\Models\Platform::class)`
- **Résultat** : `"game_platform"`.

#### Question 10
- **Question** : Prédiction de la table pivot pour `User` et `Game`.
- **Calcul** :
  - Segments : `User` → `'user'`, `Game` → `'game'`.
  - Tri alphabétique de `['user', 'game']` → `['game', 'user']`.
  - Concaténation : `game_user`.
- **Nom attendu** : `game_user`.

---

### C3 — `$game->title` et `$game->category` : deux lectures, deux chemins

#### Question 11
- **Question** : La méthode magique `__get`.
- **Chemin suivi** : `vendor/laravel/framework/src/Illuminate/Database/Eloquent/Model.php` → méthode `__get($key)`.
- **Réponse** :
  - `Game` n'a pas besoin de déclarer `public $title` car PHP appelle automatiquement la méthode magique `__get($key)` lorsqu'on tente d'accéder à une propriété inexistante ou inaccessible sur l'objet.
  - Dans `Model.php`, `__get($key)` redirige l'appel vers `$this->getAttribute($key)`.

#### Question 12
- **Question** : Le tri colonne / relation dans `getAttribute`.
- **Chemin suivi** : `vendor/laravel/framework/src/Illuminate/Database/Eloquent/Concerns/HasAttributes.php` → méthode `getAttribute($key)`.
- **Réponse** :
  - Le test `if ($this->hasAttribute($key))` vérifie si la clé correspond à une colonne de la table (ou à un accesseur/mutateur).
  - Cas colonne : appelle `$this->getAttributeValue($key)`.
  - Cas relation : vérifie `$this->isRelation($key) || $this->relationLoaded($key)` puis appelle `$this->getRelationValue($key)`.
  - Propriété de stockage des valeurs de colonnes : le tableau `$this->attributes`.

#### Question 13
- **Question** : Chemin pour `$game->title` et `$game->category`.
- **Réponse** :
  - Pour `$game->title` : `'title'` est présent dans le tableau `$this->attributes`. La condition `hasAttribute('title')` est vraie, donc `getAttribute` appelle `getAttributeValue('title')` et renvoie la valeur de la colonne.
  - Pour `$game->category` : `'category'` n'est pas une clé de `$this->attributes`. `hasAttribute('category')` est faux. `getAttribute` détecte que la méthode relation `category()` existe, et prend la branche relation en appelant `getRelationValue('category')`.

#### Question 14
- **Question** : Votre méthode appelée par le framework.
- **Chemin suivi** : `HasAttributes.php` → méthode `getRelationshipFromMethod($method)`.
- **Réponse** : La ligne `$relation = $this->$method();` exécute dynamiquement la méthode `category()` déclarée sur notre classe `App\Models\Game`.

#### Question 15
- **Question** : Le garde-fou si la méthode ne renvoie pas une relation.
- **Chemin suivi** : `HasAttributes.php` → méthode `getRelationshipFromMethod`.
- **Réponse** :
  - L'exception levée est une `\LogicException`.
  - Message exact :
    ```
    {class}::{method}() must return a relationship instance, but "null" was returned. Was the "return" keyword used?
    ```

#### Question 16
- **Question** : La mise en mémoire (cache relationnel).
- **Chemin suivi** : Exécution dans Tinker.
- **Réponse** :
  - Avant la lecture de `$game->category` : `$game->relationLoaded('category')` renvoie `false`.
  - Après la lecture : `$game->relationLoaded('category')` renvoie `true`.
  - Ce qui a changé : la relation a été mise en cache dans le tableau `$this->relations['category']` par la méthode `setRelation($method, $results)`.

#### Question 17
- **Question** : Nombre de requêtes SQL et cache mémoire.
- **Réponse** :
  - Total : 2 requêtes SQL (1 pour `Game::first()`, et 1 pour la première lecture de `$game->category`).
  - La deuxième lecture de `$game->category` n'émet aucune requête supplémentaire car `getRelationValue` constate que `relationLoaded('category')` est vrai et retourne immédiatement le modèle depuis `$this->relations['category']`.

#### Question 18
- **Question** : Coût de la boucle sur la page d'accueil (Problème N+1).
- **Réponse** :
  - Pour 20 jeux : 1 requête initiale pour `Game::all()`, plus 1 requête par jeu pour récupérer sa catégorie dans la boucle, soit 1 + 20 = **21 requêtes SQL** au total.

#### Question 19
- **Question** : Raconter le voyage de `$game->category`.
- **Synthèse** :
  Lorsqu'une vue Blade évalue l'expression `$game->category`, PHP constate que la propriété `category` n'est pas déclarée publiquement sur l'objet `Game` et déclenche la méthode magique `__get('category')`. Celle-ci délègue à `getAttribute('category')`, qui constate que `'category'` n'est pas une colonne de la table dans `$this->attributes` et vérifie si la relation est déjà chargée en mémoire. N'étant pas encore en cache, Eloquent appelle la méthode `category()` du modèle `Game`, récupère l'instance `BelongsTo`, et exécute la requête SQL correspondante pour charger la catégorie depuis la table `categories`. Le modèle `Category` obtenu est immédiatement enregistré dans le tableau interne `$this->relations['category']` avant d'être retourné pour affichage ; ainsi, tout accès ultérieur à `$game->category` sera instantanément résolu en mémoire sans réinterroger la base de données.
