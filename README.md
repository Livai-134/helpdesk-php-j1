# Helpdesk

Application de gestion des tickets informatiques - Projet POO avec PHP 8 - IPSSI Montpellier

## Présentation

Le Helpdesk est une application interne de gestion des incidents informatiques. Un collaborateur signale un problème (ordinateur en panne, Wi-Fi, messagerie...) en créant un ticket. Les techniciens consultent les demandes et font évoluer leur statut jusqu'à la fermeture.

Le projet a été construit progressivement pendant les 5 jours du module : modèle objet (Jours 1 et 2), architecture en couches (Jour 3), base MySQL, authentification et sécurité (Jour 4), puis recette, corrections et livraison (Jour 5).

## Fonctionnalités disponibles

| Fonction | État | Vérification |
|---|---|---|
| Connexion et déconnexion | Fonctionnel | Recette REC-08, `tests/authentication.php` |
| Liste des tickets (ses tickets pour un client, tous pour un technicien ou un admin) | Fonctionnel | REC-02 |
| Création d'un ticket (titre, description, priorité) avec validation | Fonctionnel | REC-03, REC-04, `tests/ticket-service.php` |
| Détail d'un ticket | Fonctionnel | REC-05, REC-06 |
| Changement de statut (ouvert, en cours, fermé) par un technicien ou un admin | Fonctionnel | REC-07 |
| Priorités (basse, normale, haute, critique) | Fonctionnel | REC-03, REC-04 |
| Contrôle des droits côté serveur | Fonctionnel | REC-08, `tests/security.php` |
| Données conservées dans MySQL | Fonctionnel | `tests/ticket-crud.php` |
| Affectation d'un ticket à un technicien | Partiel : existe dans le modèle objet (`assignTo()`), pas enregistré en base ni dans l'interface | `tests/TicketTest.php` (en mémoire) |
| Commentaires sur un ticket | Partiel : existe dans le modèle objet (`Comment`), pas enregistré en base ni dans l'interface | `tests/TicketTest.php` (en mémoire) |
| Modification du titre et de la description depuis l'interface | Non réalisé (la méthode `update()` du repository existe et est testée) | `tests/ticket-crud.php` |
| Recherche, filtres, pagination | Non réalisé | - |
| Gestion des utilisateurs depuis l'interface | Non réalisé (comptes créés par `database/seed.php`) | - |

### Droits par rôle

| Action | user (client) | technician | admin |
|---|---|---|---|
| Voir ses propres tickets | oui | oui | oui |
| Voir les tickets des autres | non (erreur 403) | oui | oui |
| Créer un ticket | oui | oui | oui |
| Changer le statut d'un ticket | non | oui | oui |

## Technologies

- PHP 8.4, programmation orientée objet sans framework
- MySQL et PDO (requêtes préparées)
- Composer pour l'autoloading PSR-4 (aucune bibliothèque externe)
- Bootstrap 5.3 (chargé depuis un CDN)
- Git et GitHub

## Prérequis

- PHP 8.4 (version utilisée : PHP 8.4.28, celle de WampServer)
- Extensions PHP `pdo` et `pdo_mysql`. Vérification : `php -r "print_r(PDO::getAvailableDrivers());"` doit afficher `mysql`
- MySQL (version utilisée : MySQL 9.7.4 de WampServer, port 3306)
- Composer (ou le fichier `composer.phar`)
- Un serveur web local : Apache de WampServer, ou le serveur intégré de PHP
- Git

## Installation

1. Cloner le dépôt dans le dossier web de WampServer :

```
cd C:\wamp64\www
git clone https://github.com/Livai-134/helpdesk-php-j1.git helpdesk
cd helpdesk
```

2. Générer l'autoloader de Composer (le dossier `vendor/` n'est pas versionné) :

```
composer dump-autoload
```

(ou `php composer.phar dump-autoload` si Composer n'est pas dans le PATH)

3. Démarrer WampServer et attendre que l'icône soit verte.

## Configuration de la base de données

1. Créer la base et les tables avec `database/schema.sql`, soit avec phpMyAdmin (onglet Importer), soit en ligne de commande :

```
C:\wamp64\bin\mysql\mysql9.7.4\bin\mysql.exe -u root < database/schema.sql
```

Attention : le script commence par supprimer les tables `tickets` et `users` si elles existent. Il sert à repartir d'une base propre.

2. Créer le fichier `.env` à la racine en copiant `.env.example`, puis adapter les valeurs à son installation. Le `.env` contient les vrais identifiants : il est dans le `.gitignore` et n'est jamais envoyé sur GitHub.

```
DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=helpdesk
DB_USER=root
DB_PASSWORD=
```

3. Remplir la base avec les comptes et les tickets de démonstration (le script vide d'abord les deux tables) :

```
php database/seed.php
```

4. Vérifier la connexion :

```
php tests/database-connection.php
```

Si la base n'est pas accessible, l'application affiche « Service momentanément indisponible », sans détail technique. Le détail est écrit dans le journal de PHP (`C:\wamp64\logs\php_error.log` avec WampServer).

Le détail des tables, des clés et des contraintes est dans `docs/base-de-donnees.md`.

## Lancement

Avec WampServer démarré, ouvrir :

```
http://localhost/helpdesk/public/
```

La page d'accueil redirige vers la connexion, ou vers la liste des tickets si l'utilisateur est déjà connecté.

Sans WampServer (MySQL doit quand même être démarré), avec le serveur intégré de PHP :

```
php -S localhost:8000 -t public
```

puis ouvrir `http://localhost:8000/`. Seul le dossier `public/` est accessible depuis le navigateur.

## Comptes de démonstration (fictifs uniquement)

Créés par `database/seed.php`, tous avec le mot de passe `Helpdesk123!` (stocké uniquement sous forme de hash dans la base) :

| E-mail | Rôle |
|---|---|
| livai.ackerman@helpdesk.test | user (client) |
| eren.jaeger@helpdesk.test | user (client) |
| erwin.smith@helpdesk.test | technician (Réseau) |
| mikasa.ackerman@helpdesk.test | admin |

## Tests et recette

**Recette du Jour 5** : 10 scénarios exécutés dans le navigateur, 3 anomalies trouvées puis corrigées, 10 sur 10 en PASS après correction. Détails dans `docs/recette-j5.md`.

**Revue de sécurité** : checklist en 8 points, tests et limites dans `docs/revue-securite-j5.md`.

**Captures d'écran** des pages principales : dossier `docs/captures/`.

**Scripts de test** (MySQL démarré). Chaque vérification affiche `[OK]` ou `[ECHEC]` :

```
php tests/database-connection.php
php tests/ticket-crud.php
php tests/ticket-service.php
php tests/authentication.php
php tests/security.php
```

Tests des Jours 1 à 3 (en mémoire, sans base de données) :

```
php tests/TicketTest.php
php tests/UserTest.php
php tests/NotificationTest.php
php tests/test-ticket.php
php tests/test-methods.php
php tests/test-encapsulation.php
```

Les tests MySQL créent leurs propres données de test (e-mails uniques) et les suppriment à la fin.

## Limites connues

- L'affectation à un technicien et les commentaires existent dans le modèle objet (Jour 2) mais ne sont pas enregistrés dans la base : il n'y a pas de table `comments` ni de colonne pour le technicien.
- Pas de modification du titre ou de la description depuis l'interface.
- Pas de recherche, de filtres ni de pagination.
- `display_errors` est coupé par l'application, mais une erreur qui arriverait avant le chargement de `config/bootstrap.php` (erreur de syntaxe par exemple) serait encore affichée tant que le réglage de WampServer reste à `On`.
- Le cookie de session n'a pas l'option `Secure` (projet en HTTP local) et le nombre de tentatives de connexion n'est pas limité.
- Bootstrap est chargé depuis un CDN : sans connexion internet, les pages s'affichent sans mise en forme.
- Les tests MySQL utilisent la même base que l'application (pas de base de test séparée).
- `displayNotification()` est une fonction et pas une classe, donc elle n'est pas chargée par l'autoloader et garde un `require_once`.

## Auteur et contexte pédagogique

Nassim Khial - Bachelor Informatique, 1re année, IPSSI Montpellier.

Module « Programmation orientée objet avec PHP 8 », projet fil rouge Helpdesk réalisé sur 5 jours, un livrable Git par jour.

---

## Organisation du dépôt (branches)

| Branche | Contenu |
|---|---|
| `j1` | Version figée à la fin du Jour 1 (classes et objets) |
| `j2` | Jour 2 (relations, héritage, interfaces, polymorphisme) |
| `j3` | Jour 3 (architecture en couches, Composer, enum) |
| `j4` | Jour 4 (MySQL, PDO, CRUD, authentification, sécurité) |
| `j5` | Jour 5 (recette, corrections, interface, documentation) |
| `main` | Toujours la dernière version du projet |

La version livrée porte le tag `v1.0.0`.

## Arborescence

```
helpdesk/
|-- config/
|   |-- database.php              (lit le .env, paramètres de connexion)
|   |-- bootstrap.php             (initialisation des pages web, gestion des erreurs, badges)
|-- database/
|   |-- schema.sql                (création de la base et des tables)
|   |-- seed.php                  (comptes et tickets de démonstration)
|-- public/                       (seul dossier accessible depuis le navigateur)
|   |-- index.php                 (page d'accueil : redirection)
|   |-- login.php / logout.php
|   |-- tickets.php               (liste + formulaire de création)
|   |-- ticket.php                (détail d'un ticket)
|   |-- ticket-create.php / ticket-status.php
|-- templates/
|   |-- header.php / footer.php   (mise en page Bootstrap 5)
|   |-- error.php                 (page d'erreur sans détail technique)
|-- src/
|   |-- Database/Database.php     (connexion PDO unique)
|   |-- Entities/                 (objets métier : User, Client, Technician, Administrator, Ticket, Comment, enum TicketStatus)
|   |-- Repositories/             (accès aux données : interface, version mémoire, TicketRepository et UserRepository MySQL)
|   |-- Services/                 (règles métier : TicketService, AuthService)
|   |-- Controllers/              (TicketController)
|   |-- Security/                 (Auth : session et pages protégées, Csrf : jetons)
|   |-- Interfaces/               (NotifiableInterface)
|   |-- Exceptions/               (TicketNotFoundException)
|-- examples/                     (démos des Jours 2 et 3, dont demo_jour3.php)
|-- tests/
|-- docs/                         (recette, revue de sécurité, base de données, bilans, captures)
|-- .env.example
|-- composer.json
|-- index.php                     (démo des Jours 1 et 2)
|-- README.md
```

Tous les fichiers de `src/` utilisent le namespace `App\...` qui correspond à leur dossier (PSR-4), par exemple `App\Services\TicketService` dans `src/Services/TicketService.php`.

Parcours d'une requête : page de `public/` → `TicketController` → `TicketService` (règles métier et droits) → `TicketRepository` (SQL avec PDO) → MySQL. Aucune page ne contient de SQL.

## Démos en ligne de commande (Jours 1 à 3)

```
php index.php
php examples/demo_jour3.php
php examples/demo_relations.php
php examples/demo_inheritance.php
php examples/demo_polymorphism.php
php examples/demo_repository.php
php examples/demo_service.php
php examples/demo_controller.php
php examples/demo_autoload.php
php examples/demo_exception.php
php examples/demo_enum.php
```

## Historique des fonctionnalités

### Jour 1

- Créer un ticket (id, titre, description, priorité, état)
- Afficher, renommer, changer la priorité et fermer un ticket
- Propriétés privées, getters et validations avec `InvalidArgumentException`

### Jour 2

- **Relations entre objets** : un ticket connaît son créateur (`User`), peut être affecté à un technicien (`assignTo()`, `getAssignedTechnician()`, `unassign()`) et contient une liste de commentaires (`addComment()`, `getComments()`).
- **Héritage** : `User` est une classe abstraite. `Client` et `Technician` en héritent et redéfinissent `getRole()`. Le technicien a en plus une spécialité.
- **Interface** : `NotifiableInterface` impose la méthode `getNotificationMessage()`. Elle est implémentée par `Ticket` et `Comment`.
- **Polymorphisme** : la fonction `displayNotification()` accepte n'importe quel objet `NotifiableInterface` et affiche son message, sans savoir s'il s'agit d'un ticket ou d'un commentaire.

### Jour 3

- **Architecture en couches** : Entities (objets métier), Repositories (stockage), Services (règles métier), Controllers (coordination).
- **Repository en mémoire** : `InMemoryTicketRepository` implémente `TicketRepositoryInterface`.
- **Service** et **contrôleur** : `TicketService` applique les règles, `TicketController` appelle le service et renvoie le résultat ou le message d'erreur.
- **Autoloading** avec Composer (PSR-4).
- **Exception personnalisée** : `TicketNotFoundException`.
- **Enum** : `TicketStatus` (`OPEN`, `IN_PROGRESS`, `CLOSED`).

### Jour 4

- **Base MySQL** : tables `users` et `tickets` reliées par une clé étrangère.
- **Connexion PDO** : la classe `Database` crée une seule connexion (mode exception, `utf8mb4`, vraies requêtes préparées). Paramètres lus dans le `.env`.
- **TicketRepository** : `findAll()`, `findById()`, `findByUserId()`, `create()`, `update()`, `delete()`, avec transformation des lignes SQL en objets `Ticket`.
- **UserRepository** : une ligne devient un objet `Client`, `Technician` ou `Administrator` selon son rôle.
- **TicketService** : description d'au moins 10 caractères, priorité autorisée, auteur existant, statut `ouvert` à la création, changement de statut, règles des droits.
- **Authentification** et **sécurité** : `password_verify()`, session régénérée, pages protégées, jeton CSRF, échappement HTML, POST obligatoire pour les modifications.

### Jour 5

- **Recette** de 10 scénarios et **corrections** de 3 anomalies : page d'accueil (AN-01), erreurs techniques affichées (AN-02), session d'un utilisateur supprimé (AN-03).
- **Interface** : badges de couleur pour les statuts et les priorités (avec le texte), message de confirmation après une création, formulaire qui garde les valeurs saisies en cas d'erreur, lien de navigation, tableau adapté aux petits écrans.
- **Documentation** : recette, revue de sécurité, README réorganisé, bilan.

## Choix de conception

- **`Utilisateur` renommé en `User`** au Jour 2. Le prénom et le nom sont regroupés dans une seule propriété `name` dans l'objet, mais séparés dans la table `users` : le repository assemble les deux.
- **User est abstraite** : un utilisateur est toujours un client, un technicien ou un administrateur.
- **Propriétés de User en `protected`**, les autres propriétés en `private`.
- **`getDisplayName()`** est écrite une seule fois dans User mais utilise `getRole()` : elle affiche « Livai Ackerman (Client) » ou « Erwin Smith (Technicien) » selon l'objet.
- **Le créateur du ticket est obligatoire**, le technicien est facultatif (`?Technician`).
- **Valeurs en français** pour la priorité et le statut, dans le code comme dans la base.
- **Le service dépend de l'interface** `TicketRepositoryInterface` : le repository en mémoire (Jour 3) et le repository MySQL (Jour 4) sont interchangeables sans modifier le service.
- **L'id d'un nouveau ticket** est donné par le repository (`AUTO_INCREMENT` de MySQL) grâce à `Ticket::assignId()`. Au Jour 3, il était calculé par le service.
- **Le repository reçoit la connexion PDO** dans son constructeur : une seule connexion pour toute l'application.
- **Les règles des droits sont dans le service** (`canAccess()`, `canChangeStatus()`).
- **Le demandeur d'un nouveau ticket est toujours l'utilisateur connecté**, jamais une valeur envoyée par le formulaire.
- **Même message d'erreur** pour un e-mail inconnu et un mauvais mot de passe.
- **Gestion des erreurs** : un gestionnaire d'exceptions global écrit le détail dans le journal et affiche une page simple à l'utilisateur.
- **Les fonctions d'affichage** (`e()`, `statusBadge()`, `priorityBadge()`) sont dans `config/bootstrap.php` : la couleur des badges relève de la présentation, pas du métier.
- **Les tests utilisent une fonction `verifier()`** plutôt que `assert()`, car les assertions PHP peuvent être désactivées.

Autres documents : `docs/relations-objets.md`, `docs/diagramme-classes.md` (Jour 2), `docs/base-de-donnees.md`, `docs/bilan-j1.md`, `docs/bilan-jour-2.md`, `docs/bilan-jour-4.md`, `docs/bilan-jour-5.md`.

## Difficultés rencontrées

### Jour 1

- La commande `php` n'était pas reconnue dans le terminal : PHP était installé avec Wamp mais pas dans le PATH. J'ai ajouté le dossier `C:\wamp64\bin\php\php8.4.28` au PATH.
- Après le passage des propriétés en `private`, le premier fichier de test ne marchait plus car il modifiait `$ticket->priority` directement. Je l'ai adapté pour utiliser les getters et `changePriority()`.
- Les messages "LF will be replaced by CRLF" de Git au moment du `git add` : ce ne sont pas des erreurs, Git adapte juste les fins de ligne à Windows.

### Jour 2

- Quand le créateur est devenu obligatoire dans `Ticket`, les tests du Jour 1 ne fonctionnaient plus car ils créaient des tickets sans créateur. J'ai ajouté un client dans chacun d'eux.
- Une classe qui fait `implements NotifiableInterface` a besoin que l'interface soit déjà chargée. J'ai donc mis un `require_once` vers l'interface en haut de `Ticket.php` et `Comment.php`.

### Jour 3

- Pour tester l'autoloading, j'ai renommé temporairement le namespace de `Client.php` en `App\Entity` : PHP affiche `Class "App\Entity\User" not found` : `Client` cherche maintenant `User` dans le mauvais namespace, et le namespace ne correspond plus au dossier. J'ai remis `App\Entities` et tout refonctionne.
- `composer` n'était pas reconnu dans le terminal après l'installation. J'ai utilisé `composer.phar` directement dans le projet (`php composer.phar dump-autoload`) et je l'ai ajouté au `.gitignore`.
- Après avoir ajouté les namespaces, `InvalidArgumentException` n'était plus trouvée dans les entités : PHP la cherchait dans `App\Entities`. Il a fallu ajouter `use InvalidArgumentException;`.
- Avec l'enum, il a fallu remplacer `"ouvert"` par `TicketStatus::OPEN` dans tous les tests et exemples, et afficher le statut avec `->value`.
- Les anciens tests et exemples utilisaient des `require` vers `src/Entity/`. Je les ai remplacés par l'autoloader et des `use`.

### Jour 4

- MySQL ne répondait pas au premier lancement du script SQL (`Can't connect to MySQL server`) : WampServer n'était pas démarré. Après l'avoir lancé (icône verte), tout a fonctionné.
- Après des tests de suppression, les nouveaux tickets ne repartaient pas à l'id 1 : c'est normal, MySQL ne réutilise jamais un id `AUTO_INCREMENT`.
- Dans `tests/security.php`, `session_start()` affichait un avertissement « headers already sent » parce qu'un `echo` avait déjà eu lieu. La session doit être démarrée avant tout affichage.
- Avec MySQL, c'est la base qui choisit l'id : il a fallu retirer `nextId()` du service et ajouter `assignId()` dans `Ticket`.

### Jour 5

- La recette a montré 3 anomalies qui n'étaient pas visibles en utilisation normale : la page d'accueil était restée celle du Jour 3, une base arrêtée affichait les chemins des fichiers, et une réinitialisation de la base pendant une session provoquait une erreur PHP. Chacune a été reproduite, corrigée dans la bonne couche, puis retestée (voir `docs/recette-j5.md`).

## Avancement du module

- [x] Jour 1 : classes, objets, propriétés et méthodes
- [x] Jour 2 : relations, héritage, interfaces et polymorphisme
- [x] Jour 3 : architecture en couches, namespaces, autoloading et Composer
- [x] Jour 4 : MySQL, PDO, repositories et sécurisation
- [x] Jour 5 : recette, corrections, documentation et livraison
