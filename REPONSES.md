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
  - `route:list` affiche **34 routes** au total (« Showing [34] routes ») dans l'état actuel du projet :
    - **26 routes de l'application** (`route:list --except-vendor`) : `/`, `game/{id}`, les 3 routes de la wishlist, les 4 routes d'authentification (`login` en GET et POST, `login/demo`, `logout`) et les 3 CRUD `Route::resource` (5 routes pour `games`, 6 pour `categories`, 6 pour `platforms`).
    - **8 routes ajoutées par le framework et les paquets** : `up` (health check), `storage/{path}` en GET et PUT (disque local), et 5 routes `_debugbar/...` de la Debugbar.
  - L'URL `/up` de la question 6 y est bien présente.
- **Méthode** : Commandes `./vendor/bin/sail artisan route:list` et `./vendor/bin/sail artisan route:list --except-vendor` exécutées dans le conteneur.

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

---

## Séance 4 — N+1

### Diagnostic avant eager loading (A3.3)
> Mesures relevées dans l'onglet *Queries* de la Debugbar sur `GET /` (base issue de `migrate:fresh --seed` : 20 jeux), en retirant temporairement tous les `with(['category', 'platforms'])` de `GameController::index` pour la mesure « avant ». Les 3 requêtes de session (`sessions`) sont incluses dans les totaux.

- **Nombre total de requêtes sur l'accueil** : **71 requêtes**, pour environ 130 ms de temps SQL cumulé.
  - 9 requêtes « utiles » : jeu à la une, podium des 6 mieux notés, `count(*)` et page de 9 jeux de la pagination, catégories avec `withCount`, catégories avec `withAvg`, et les 3 rangées RPG / Action / Aventure.
  - 3 requêtes de session.
  - **59 requêtes N+1** : 30 pour les catégories et 29 pour les plateformes, une par jeu affiché (un même jeu peut apparaître dans plusieurs blocs de la page).
- **SQL de la requête qui se répète (problème N+1)** :
  ```sql
  select * from `categories` where `categories`.`id` = ? limit 1
  ```
  Cette requête est exécutée **30 fois**, une fois par jeu pour charger sa relation `category`. De la même façon, la requête de jointure `platforms` / `game_platform` (`where game_platform.game_id = ?`) est exécutée **29 fois**, une par jeu pour ses plateformes.

### Mesure après correction (A4.3)
- **Nombre total de requêtes après correction** : **24 requêtes**, pour environ 24 ms de temps SQL cumulé.
  - Les mêmes 9 requêtes « utiles » et 3 requêtes de session.
  - 12 requêtes d'eager loading : 2 (`categories` + `platforms`) pour chacune des 6 listes de jeux chargées.
- **Gain constaté** : **47 requêtes en moins (71 → 24, soit −66 %)**, et un temps SQL divisé par environ 5 (130 ms → 24 ms). Surtout, le nombre de requêtes ne dépend plus du nombre de jeux affichés : il reste fixe, alors qu'il augmentait de 2 par jeu avant la correction.
- **Ce que `with(['category', 'platforms'])` a changé dans le SQL exécuté** :
  Au lieu de déclencher une requête `SELECT` unitaire dans chaque itération de la boucle (`N+1`), Eloquent intercepte les clés étrangères (`category_id` et IDs des jeux), et exécute seulement deux requêtes groupées d'eager loading :
  1. `select * from `categories` where `categories`.`id` in (1, 2, 3, 4, ...)`
  2. `select `platforms`.*, `game_platform`.`game_id` as `pivot_game_id`, `game_platform`.`platform_id` as `pivot_platform_id` from `platforms` inner join `game_platform` on `platforms`.`id` = `game_platform`.`platform_id` where `game_platform`.`game_id` in (...)`
  Les relations sont ensuite pré-associées et injectées directement en mémoire dans la collection de modèles, éliminant tout appel supplémentaire à la base de données lors du rendu de la vue Blade.

---

## Séance 4 — Sous le capot

### C1 — D'où vient `when()`

#### Question 1 — La filière du trait
- **Chemin suivi** :
  `vendor/laravel/framework/src/Illuminate/Database/Eloquent/Builder.php`
  → ligne de `use BuildsQueries;` (trait `Illuminate\Database\Concerns\BuildsQueries`)
  → `vendor/laravel/framework/src/Illuminate/Database/Concerns/BuildsQueries.php`
  → ligne de `use Conditionable;` (trait `Illuminate\Support\Traits\Conditionable`)
  → `vendor/laravel/framework/src/Illuminate/Conditionable/Traits/Conditionable.php` (où vit la méthode `when`).
- **Chaîne complète** :
  `Illuminate\Database\Eloquent\Builder` → `Illuminate\Database\Concerns\BuildsQueries` → `Illuminate\Support\Traits\Conditionable` (`Conditionable.php`).

#### Question 2 — Le cœur de `when`
- **Chemin suivi** : `Illuminate/Conditionable/Traits/Conditionable.php` → méthode `when($value = null, ?callable $callback = null, ?callable $default = null)`.
- **Réponse** :
  - Quand `$value` est falsy (`null`, chaîne vide, `false`), la condition `if ($value)` n'est pas vérifiée (et en l'absence de `$default`), la méthode exécute la ligne finale `return $this;`.
  - La méthode renvoie donc l'instance courante du Query Builder (`$this`) sans altération de la requête.
  - La chaîne `->when(null, ...)->orderByDesc(...)` continue ainsi sans aucune erreur car `when` renvoie toujours un objet `Builder` sur lequel toutes les méthodes de requêtes peuvent continuer à être appelées de manière fluide.

#### Question 3 — Le `??` du callback
- **Chemin suivi** : `Conditionable.php` → ligne `return $callback($this, $value) ?? $this;`.
- **Réponse** :
  - Les **deux arguments** que la closure `fn ($query, $id) => ...` reçoit sont :
    1. `$this` : l'instance courante du Query Builder.
    2. `$value` : la valeur testée (par exemple `$id` provenant de `$request->query('category')`).
  - Si la closure ne renvoie rien (retourne `null` ou omet le `return`), l'opérateur de coalescence nulle `?? $this` se déclenche et retourne automatiquement `$this`, ce qui évite de briser la chaîne d'appels même si l'utilisateur oublie de retourner la requête modifiée.

#### Question 4 — À vous d'appliquer (Prédiction et toSql)
- **Requête** : `Game::where('featured', true)->when(null, fn ($q) => $q->where('rating', '>', 9))->toSql()`
- **Prédiction** :
  Comme le premier argument passé à `when` est `null` (falsy), le callback n'est pas exécuté. La clause `where('rating', '>', 9)` n'est pas ajoutée. Le SQL prédit est donc simplement :
  `select * from "games" where "featured" = ?` (avec le binding correspondant).
- **Vérification réelle dans Tinker** :
  ```sql
  select * from `games` where `featured` = ?
  ```

---

### C2 — Comment `paginate()` fabrique les pages

#### Question 5 — La méthode `paginate`
- **Chemin suivi** : `vendor/laravel/framework/src/Illuminate/Database/Eloquent/Builder.php` → méthode `paginate()`.
- **Rôle des 3 appels (en une phrase par appel)** :
  1. `Paginator::resolveCurrentPage($pageName)` : Résout et extrait le numéro de la page actuelle depuis la requête HTTP (en lisant le paramètre d'URL `?page=...`, avec repli sur `1` par défaut).
  2. `getCountForPagination()` : Exécute une requête SQL `SELECT COUNT(*) AS aggregate` pour obtenir le volume total d'enregistrements correspondants afin de calculer le nombre total de pages disponibles.
  3. `forPage($page, $perPage)` : Calcule et applique les bornes SQL `LIMIT` et `OFFSET` sur le constructeur de requêtes pour ne récupérer en base que la tranche de données de la page demandée.

#### Question 6 — Le comptage
- **Chemin suivi** : Exécution de `Game::paginate(5)` avec `DB::enableQueryLog()`.
- **Nombre de requêtes exécutées** : 2 requêtes SQL.
- **SQL des deux requêtes** :
  1. Requête de décompte global :
     ```sql
     select count(*) as `aggregate` from `games`
     ```
  2. Requête d'extraction bornée :
     ```sql
     select * from `games` limit 5 offset 0
     ```

#### Question 7 — `forPage`, la clause qui borne
- **Chemin suivi** : `vendor/laravel/framework/src/Illuminate/Database/Query/Builder.php` → méthode `forPage($page, $perPage)`.
- **Clauses SQL produites** :
  La méthode applique `return $this->offset(($page - 1) * $perPage)->limit($perPage);`.
- **Calcul pour `?page=3` avec 5 par page** :
  - `limit` = `5`
  - `offset` = `(3 - 1) * 5` = `10`
  (La base saute les 10 premiers enregistrements et retourne les 5 suivants, soit les éléments du 11e au 15e).

#### Question 8 — L'objet paginé
- **Chemin suivi** : Exécution dans Tinker avec `App\Models\Game::paginate(5)`.
- **Valeurs sur la base WishFlix** :
  - `$p->total()` = `20`
  - `$p->currentPage()` = `1`
  - `$p->lastPage()` = `4`
  - `$p->perPage()` = `5`
- **Nom de la classe de `$p`** :
  `Illuminate\Pagination\LengthAwarePaginator`

#### Question 9 — Raconter ce qui se passe entre `?page=2` et la vue
1. Le navigateur émet une requête HTTP `GET /?page=2` reçue par Laravel et routée vers `GameController::index`.
2. Lors de l'appel à `->paginate(9)`, Laravel invoque `Paginator::resolveCurrentPage('page')`, qui inspecte les paramètres d'URL de la requête en cours et résout le numéro de page active à `2`.
3. Le Query Builder génère et exécute d'abord une requête d'agrégation `SELECT count(*) as aggregate FROM games` pour connaître le nombre global de jeux filtrés et en déduire le nombre total de pages.
4. Ensuite, la méthode `forPage(2, 9)` applique à la requête principale les clauses de restriction `LIMIT 9 OFFSET 9` afin d'extraire uniquement le sous-ensemble de jeux correspondant à la page 2.
5. Eloquent instancie et renvoie un objet `LengthAwarePaginator` contenant les 9 modèles de la page ainsi que toutes les métadonnées (page courante, total, liens, etc.).
6. Dans la vue Blade, la directive `@foreach ($games as $game)` itère directement sur la tranche de 9 jeux, tandis que l'appel `{{ $games->links() }}` génère le composant HTML complet de navigation pagination (boutons précédent/suivant et numéros de pages), en préservant automatiquement tous les filtres de recherche et de catégorie grâce à l'appel `withQueryString()`.


---

## Séance 5 — Sous le capot

### C1 — Qui refuse la requête sans jeton ?

- **Chemin suivi** :
  - `vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/ValidateCsrfToken.php` (qui étend `PreventRequestForgery`, remplaçant `VerifyCsrfToken`)
  - `vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/PreventRequestForgery.php` → méthodes `handle()`, `isReading()`, `tokensMatch()`, `getTokenFromRequest()`
- **Réponses** :
  1. **Quelles conditions laissent passer une requête ?**
     Dans `handle($request, Closure $next)`, la requête passe si **au moins une** de ces 5 conditions est vraie :
     - `$this->isReading($request)` : la requête utilise un verbe HTTP de lecture (`HEAD`, `GET`, `OPTIONS`).
     - `$this->runningUnitTests()` : l'application s'exécute dans le cadre de tests unitaires en console.
     - `$this->inExceptArray($request)` : l'URI figure dans la liste d'exclusions `$except`.
     - `$this->hasValidOrigin($request)` : l'en-tête `Sec-Fetch-Site` vaut `same-origin` (ou `same-site` si autorisé).
     - `$this->tokensMatch($request)` : le jeton CSRF de la requête correspond à celui de la session.
     Si aucune n'est vérifiée, le middleware lève une `TokenMismatchException` (que Laravel traduit en réponse HTTP **419 Page Expired**).
  2. **Pourquoi un `GET` n'est-il jamais vérifié ?**
     Parce que `isReading($request)` teste `in_array($request->method(), ['HEAD', 'GET', 'OPTIONS'])` et renvoie `true` pour `GET`. Par convention HTTP, ces méthodes sont sûres (lecture seule, sans modification d'état côté serveur), donc la vérification de jeton est court-circuitée dès la première condition du `if`.
  3. **D'où vient le jeton auquel `_token` est comparé ?**
     Dans `tokensMatch($request)`, `getTokenFromRequest($request)` extrait le jeton envoyé par le client (champ `_token`, en-tête `X-CSRF-TOKEN`, ou cookie `X-XSRF-TOKEN` déchiffré), puis le compare en temps constant via `hash_equals($request->session()->token(), $token)` au **jeton stocké dans la session côté serveur** (`$request->session()->token()`).

---

### C2 — Comment `_method=PUT` devient un PUT ?

- **Chemin suivi** :
  - `vendor/symfony/http-foundation/Request.php` → méthodes `getMethod()` et `enableHttpMethodParameterOverride()`
- **Réponses** :
  1. **À quelle condition le champ `_method` est-il pris en compte ?**
     Dans `getMethod()`, la surcharge par `_method` n'est évaluée que si :
     - La requête HTTP réelle reçue par le serveur est un **`POST`** (`'POST' === $this->method`), et que la surcharge est autorisée (`self::$allowedHttpMethodOverride ?? true`).
     - Aucun en-tête `X-HTTP-METHOD-OVERRIDE` n'a déjà été fourni, **et** `self::$httpMethodParameterOverride` est activé à `true` (via `Request::enableHttpMethodParameterOverride()`, appelé au démarrage de Laravel).
     - La valeur fournie (en majuscules) est une chaîne de lettres alphabétiques valide et **n'est pas** `GET`, `HEAD`, `CONNECT` ni `TRACE`.
  2. **Que se passerait-il avec un `GET` portant `_method=DELETE` ?**
     Dès le début de `getMethod()`, la condition `if ('POST' !== $this->method || ...)` est vraie pour un `GET` : Symfony retourne immédiatement `'GET'` sans jamais lire le paramètre `_method`. Une route `DELETE` ne sera donc jamais déclenchée via un simple lien ou une requête `GET`.

---

### C3 — Comment `{game}` devient un `Game` ?

- **Chemin suivi** :
  - `vendor/laravel/framework/src/Illuminate/Routing/ImplicitRouteBinding.php` → méthode `resolveForRoute($container, $route)`
  - `vendor/laravel/framework/src/Illuminate/Database/Eloquent/Model.php` → méthodes `resolveRouteBinding($value, $field = null)` et `resolveRouteBindingQuery($query, $value, $field = null)`
- **Réponses** :
  1. **Comment Laravel sait-il que le paramètre est un modèle ?**
     Dans `resolveForRoute()`, Laravel inspecte les paramètres typés de la méthode du contrôleur via `$route->signatureParameters(['subClass' => UrlRoutable::class])` (tous les modèles Eloquent implémentent l'interface `UrlRoutable`). Il fait ensuite correspondre le nom du paramètre PHP (ex. `$game`) avec le nom du segment dans l'URI (`{game}`) via `getParameterName()`, puis instancie la classe du modèle grâce au conteneur (`$container->make(Reflector::getParameterClassName($parameter))`).
  2. **Quelle méthode du modèle charge l'enregistrement ?**
     `ImplicitRouteBinding::resolveForRoute()` appelle `$instance->resolveRouteBinding($parameterValue, $route->bindingFieldFor($parameterName))` sur le modèle `Model` (qui délègue à `resolveRouteBindingQuery($this, $value, $field)->first()`).
  3. **Quelle exception produit la 404 ?**
     Si `resolveRouteBinding(...)` renvoie `null` (aucun enregistrement trouvé en base), `resolveForRoute()` lève une **`Illuminate\Database\Eloquent\ModelNotFoundException`**, que le gestionnaire d'exceptions de Laravel convertit automatiquement en réponse HTTP **404 Not Found**.

---

## Séance 6 — Sous le capot

### C1 — Qui vous renvoie vers `/login` ?

- **Chemin suivi** :
  - `vendor/laravel/framework/src/Illuminate/Auth/Middleware/Authenticate.php` → méthodes `handle()`, `authenticate()`, `unauthenticated()` et `redirectTo()`
  - `vendor/laravel/framework/src/Illuminate/Auth/AuthenticationException.php` → méthode `redirectTo()`
  - `vendor/laravel/framework/src/Illuminate/Foundation/Exceptions/Handler.php` → méthodes `render()` puis `unauthenticated()`
  - `vendor/laravel/framework/src/Illuminate/Foundation/Configuration/ApplicationBuilder.php` → méthode `withMiddleware()`
- **Réponses** :
  1. **Quelle exception le middleware lance-t-il ?**
     `handle()` appelle `authenticate($request, $guards)`, qui teste `$this->auth->guard($guard)->check()` pour chaque garde (la garde `web` par défaut). Si aucune garde ne trouve d'utilisateur connecté, `unauthenticated()` lance une **`Illuminate\Auth\AuthenticationException`** (message `Unauthenticated.`). Le troisième argument de l'exception est l'URL de redirection : `null` si la requête attend du JSON, sinon `$this->redirectTo($request)`.
  2. **Où est-elle transformée en redirection ?**
     Dans `Handler::render()`, le `match (true)` envoie toute `AuthenticationException` vers `Handler::unauthenticated()`. Cette méthode récupère l'URL avec `$exception->redirectTo($request)` puis renvoie `redirect()->guest($redirectTo)`. `guest()` (dans `Illuminate/Routing/Redirector.php`) mémorise d'abord l'URL demandée comme **URL « intended »** dans la session : c'est elle que `redirect()->intended()` réutilise après la connexion (étape A4 : on revient sur `/games/create`).
  3. **Pourquoi la route de connexion doit-elle s'appeler `login` ?**
     Le middleware ne connaît aucune URL en dur : il appelle un callback. Ce callback est déclaré par défaut dans `ApplicationBuilder::withMiddleware()` : `->redirectGuestsTo(fn () => route('login'))`. Le framework génère donc l'URL à partir du **nom** de route `login`. Si aucune route ne portait ce nom, `route('login')` lèverait une `RouteNotFoundException` (erreur 500) au lieu de rediriger. On pourrait changer ce comportement avec `$middleware->redirectGuestsTo(...)` dans `bootstrap/app.php`.
  4. **Que reçoit une requête qui attend du JSON ?**
     `Handler::unauthenticated()` teste d'abord `shouldReturnJson()` et renvoie alors `response()->json(['message' => 'Unauthenticated.'], 401)`, sans redirection. Dans WishFlix, `bootstrap/app.php` déclare `shouldRenderJsonWhen(... $request->is('api/*') || $request->expectsJson())`.
     Vérification : `curl -H "Accept: application/json" http://localhost/wishlist` renvoie **401** avec `{"message":"Unauthenticated."}`.

---

### C2 — Comment `Auth::attempt()` vérifie le mot de passe ?

- **Chemin suivi** :
  - `app/Http/Requests/Auth/LoginRequest.php` → méthode `authenticate()`
  - `vendor/laravel/framework/src/Illuminate/Auth/SessionGuard.php` → méthodes `attempt()`, `hasValidCredentials()`, `login()` et `updateSession()`
  - `vendor/laravel/framework/src/Illuminate/Auth/EloquentUserProvider.php` → méthodes `retrieveByCredentials()` et `validateCredentials()`
  - `vendor/laravel/framework/src/Illuminate/Hashing/BcryptHasher.php` et `AbstractHasher.php` → méthode `check()`
- **Réponses** :
  1. **Dans quel ordre l'utilisateur est-il cherché puis le mot de passe vérifié ?**
     - `LoginRequest::authenticate()` vérifie d'abord la limite de tentatives (`ensureIsNotRateLimited()`), puis appelle `Auth::attempt($this->only('email', 'password'), $this->boolean('remember'))`.
     - **1. Recherche de l'utilisateur** : `SessionGuard::attempt()` appelle `$this->provider->retrieveByCredentials($credentials)`. Dans `EloquentUserProvider`, cette méthode **retire du tableau toutes les clés qui contiennent `password`**, puis ajoute un `where` par clé restante (`where('email', ...)`) et exécute `->first()`. Le mot de passe ne sert donc jamais à chercher l'utilisateur en SQL.
     - **2. Vérification du mot de passe** : `attempt()` appelle `hasValidCredentials($user, $credentials)`, qui renvoie `false` si l'utilisateur est `null`, sinon délègue à `$this->provider->validateCredentials($user, $credentials)`.
  2. **Quelle méthode compare la saisie à l'empreinte ?**
     `EloquentUserProvider::validateCredentials()` lit l'empreinte avec `$user->getAuthPassword()` puis appelle **`$this->hasher->check($plain, $hashed)`**. Pour bcrypt, `BcryptHasher::check()` vérifie que l'empreinte est bien au format bcrypt, puis `AbstractHasher::check()` appelle la fonction PHP **`password_verify($value, $hashedValue)`** : elle relit le sel et le coût stockés dans l'empreinte (`$2y$12$…`), hache la saisie avec eux et compare les deux résultats.
  3. **Que fait `attempt()` quand les identifiants sont bons ?**
     - `rehashPasswordIfRequired()` : ré-hache et enregistre le mot de passe si `needsRehash()` indique que l'empreinte ne correspond plus au réglage actuel (coût bcrypt modifié, par exemple).
     - **`login($user, $remember)`** : `updateSession()` enregistre l'identifiant de l'utilisateur dans la session (`login_web_…`) et **régénère l'identifiant de session** ; un cookie « se souvenir de moi » est mis en file si `$remember` vaut `true` ; l'événement `Login` est déclenché ; `setUser()` mémorise l'utilisateur pour la suite de la requête.
     - `attempt()` renvoie `true`. En cas d'échec, il déclenche l'événement `Failed` et renvoie `false` : `LoginRequest` incrémente alors le compteur de tentatives et lance une `ValidationException` sur le champ `email` (message `auth.failed`).
     - Tout le corps d'`attempt()` est exécuté dans un `Timebox` : la réponse prend toujours au moins le même temps, que l'email existe ou non, pour qu'on ne puisse pas deviner les comptes existants en chronométrant les réponses.

---

### C3 — Où la valeur liée quitte-t-elle le SQL ?

- **Chemin suivi** :
  - `vendor/laravel/framework/src/Illuminate/Database/Connection.php` → méthodes `select()`, `getPdoForSelect()`, `bindValues()` et `prepareBindings()`
  - `vendor/laravel/framework/src/Illuminate/Database/Connectors/Connector.php` → propriété `$options`
- **Réponses** :
  1. **À quel moment le texte SQL est-il envoyé à la base, et à quel moment les valeurs ?**
     Dans `Connection::select()` :
     1. `$this->getPdoForSelect($useReadPdo)->prepare($query)` envoie **le texte SQL seul**, avec ses `?` (`SELECT id, title, rating FROM games WHERE title LIKE ?`). La base l'analyse et le compile à ce moment-là, sans aucune valeur.
     2. `$this->bindValues($statement, $this->prepareBindings($bindings))` associe chaque valeur à son `?` : pour chaque binding, `bindValues()` appelle `$statement->bindValue($key + 1, $value, $type)`, avec le type `PDO::PARAM_INT` pour un entier, `PDO::PARAM_LOB` pour une ressource, sinon `PDO::PARAM_STR`.
     3. `$statement->execute()` envoie **les valeurs**, séparément de la requête, puis `fetchAll()` lit les résultats.

     C'est bien le cas dans WishFlix : `Connector::$options` fixe `PDO::ATTR_EMULATE_PREPARES => false`, donc PDO utilise de vraies requêtes préparées côté MariaDB. Vérification dans Tinker : `DB::connection()->getPdo()->getAttribute(PDO::ATTR_EMULATE_PREPARES)` renvoie `false`.
  2. **Quelle classe PHP (pas Laravel) fait le travail ?**
     L'extension **PDO** de PHP : la connexion est un objet `PDO` (ici sa sous-classe `Pdo\Mysql`), et `prepare()` renvoie un **`PDOStatement`**, dont les méthodes `bindValue()` et `execute()` font l'envoi. Laravel ne fait qu'appeler ces méthodes.
  3. **Pourquoi une apostrophe dans la valeur ne peut-elle plus fermer la chaîne SQL ?**
     Parce que la valeur ne fait jamais partie du texte SQL. La requête a été analysée par la base au moment de `prepare()`, quand elle ne contenait qu'un `?`. La valeur `zzz' UNION SELECT id, email, password FROM users -- x` arrive ensuite comme une simple donnée de type chaîne pour ce `?` : l'apostrophe y est un caractère comme un autre, et la base cherche littéralement un titre contenant ce texte. Résultat de l'étape A8.3 : `[]`.
