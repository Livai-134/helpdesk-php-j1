# Helpdesk

Projet POO avec PHP 8 - IPSSI Montpellier

## Présentation

Le Helpdesk est une application interne de gestion des incidents informatiques. Un client signale un problème (ordinateur en panne, Wi-Fi, messagerie...), un ticket est créé, un technicien le prend en charge, des commentaires sont échangés, puis le ticket est fermé.

Depuis le Jour 4, les utilisateurs et les tickets sont enregistrés dans une base MySQL. Une interface web permet de se connecter, de consulter ses tickets et d'en créer de nouveaux.

## Organisation du dépôt (branches)

| Branche | Contenu |
|---|---|
| `j1` | Version figée à la fin du Jour 1 (classes et objets) |
| `j2` | Travail du Jour 2 (relations, héritage, interfaces, polymorphisme) |
| `j3` | Travail du Jour 3 (architecture en couches, Composer, enum) |
| `j4` | Travail du Jour 4 (MySQL, PDO, CRUD, authentification, sécurité) |
| `main` | Toujours la dernière version du projet |

## Prérequis

- PHP 8.4 (version utilisée : PHP 8.4.28, celle de WampServer)
- Extensions PHP `pdo` et `pdo_mysql` (vérification : `php -r "print_r(PDO::getAvailableDrivers());"` doit afficher `mysql`)
- MySQL (version utilisée : MySQL 9.7.4 de WampServer, port 3306)
- Composer (pour l'autoloading)
- Un serveur web local : Apache de WampServer
- Un terminal (PowerShell) et Git

## Installation

1. Cloner le dépôt dans `C:\wamp64\www\helpdesk`, puis générer l'autoloader de Composer (le dossier `vendor/` n'est pas versionné) :

```
php composer.phar dump-autoload
```

2. Démarrer WampServer (icône verte).

3. Créer la base et les tables à partir de `database/schema.sql`, avec phpMyAdmin (onglet Importer) ou en ligne de commande :

```
C:\wamp64\bin\mysql\mysql9.7.4\bin\mysql.exe -u root < database/schema.sql
```

4. Créer le fichier de configuration `.env` en copiant `.env.example`, puis adapter les valeurs si besoin. Le `.env` contient les vrais identifiants et n'est jamais envoyé sur GitHub (il est dans le `.gitignore`).

```
DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=helpdesk
DB_USER=root
DB_PASSWORD=
```

5. Remplir la base avec les comptes et les tickets de test :

```
php database/seed.php
```

## Comptes de test

Créés par `database/seed.php`, tous avec le mot de passe `Helpdesk123!` (stocké uniquement sous forme de hash) :

| E-mail | Rôle |
|---|---|
| livai.ackerman@helpdesk.test | user (client) |
| hange.zoe@helpdesk.test | user (client) |
| erwin.smith@helpdesk.test | technician (Réseau) |
| dot.pixis@helpdesk.test | admin |

## Lancer le projet

Application web du Jour 4 (WampServer démarré) :

```
http://localhost/helpdesk/public/login.php
```

Scénario complet du Jour 3 (architecture en couches, en mémoire) :

```
php public/index.php
```

Ancienne démo des Jours 1 et 2 :

```
php index.php
```

Démos des différentes couches (Jour 3) :

```
php examples/demo_repository.php
php examples/demo_service.php
php examples/demo_controller.php
php examples/demo_autoload.php
php examples/demo_exception.php
php examples/demo_enum.php
```

Scripts de démonstration du Jour 2 :

```
php examples/demo_relations.php
php examples/demo_inheritance.php
php examples/demo_polymorphism.php
```

## Tests

Tests du Jour 4 (MySQL doit être démarré) :

```
php tests/database-connection.php
php tests/ticket-crud.php
php tests/ticket-service.php
php tests/authentication.php
php tests/security.php
```

Tests des Jours 1 à 3 :

```
php tests/TicketTest.php
php tests/UserTest.php
php tests/NotificationTest.php
```

Chaque vérification affiche `[OK]` ou `[ECHEC]`. Les tests du Jour 1 sont toujours disponibles :

```
php tests/test-ticket.php
php tests/test-methods.php
php tests/test-encapsulation.php
```

## Arborescence

```
helpdesk/
|-- config/
|   |-- database.php              (lit le .env, paramètres de connexion)
|   |-- bootstrap.php             (initialisation commune des pages web)
|-- database/
|   |-- schema.sql                (création de la base et des tables)
|   |-- seed.php                  (comptes et tickets de test)
|-- public/                       (pages web)
|   |-- login.php / logout.php
|   |-- tickets.php               (liste + formulaire de création)
|   |-- ticket.php                (détail d'un ticket)
|   |-- ticket-create.php / ticket-status.php
|   |-- index.php                 (scénario du Jour 3, en ligne de commande)
|-- templates/
|   |-- header.php / footer.php   (mise en page Bootstrap 5)
|-- src/
|   |-- Database/
|   |   |-- Database.php          (connexion PDO unique)
|   |-- Entities/                 (objets métier)
|   |   |-- User.php, Client.php, Technician.php, Administrator.php
|   |   |-- Ticket.php, Comment.php
|   |   |-- TicketStatus.php      (enum des statuts)
|   |-- Repositories/             (accès aux données)
|   |   |-- TicketRepositoryInterface.php
|   |   |-- InMemoryTicketRepository.php
|   |   |-- TicketRepository.php  (MySQL)
|   |   |-- UserRepository.php    (MySQL)
|   |-- Services/                 (règles métier)
|   |   |-- TicketService.php
|   |   |-- AuthService.php
|   |   |-- displayNotification.php
|   |-- Controllers/
|   |   |-- TicketController.php
|   |-- Security/
|   |   |-- Auth.php              (session, connexion, pages protégées)
|   |   |-- Csrf.php              (jetons CSRF)
|   |-- Interfaces/
|   |   |-- NotifiableInterface.php
|   |-- Exceptions/
|   |   |-- TicketNotFoundException.php
|-- examples/
|-- tests/
|-- docs/
|-- .env.example
|-- composer.json
|-- index.php
|-- README.md
```

Tous les fichiers de `src/` utilisent le namespace `App\...` qui correspond à leur dossier (PSR-4), par exemple `App\Services\TicketService` dans `src/Services/TicketService.php`.

## Fonctionnalités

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
- **Repository en mémoire** : `InMemoryTicketRepository` range les tickets dans un tableau `[id => Ticket]` et implémente `TicketRepositoryInterface` (`save`, `findById`, `findAll`, `delete`).
- **Service** : `TicketService` crée un ticket (titre et description obligatoires, statut `ouvert`, demandeur obligatoire), le consulte, le ferme (refus si déjà fermé) et le supprime (erreur si introuvable).
- **Contrôleur** : `TicketController` appelle le service et renvoie un tableau avec `success` et le ticket, ou le message d'erreur.
- **Autoloading** avec Composer (PSR-4) : plus besoin de `require` pour chaque classe.
- **Exception personnalisée** : `TicketNotFoundException` (hérite de `RuntimeException`) est lancée par le service quand un ticket n'existe pas, avec le message « Ticket introuvable : identifiant 999. ». Le contrôleur l'attrape pour que l'application ne s'arrête pas.
- **Enum** : `TicketStatus` (`OPEN`, `IN_PROGRESS`, `CLOSED`) remplace les chaînes de caractères pour le statut. Le ticket a une méthode `startProgress()` pour passer en cours.

### Jour 4

- **Base MySQL** : tables `users` et `tickets` reliées par une clé étrangère (détails dans `docs/base-de-donnees.md`).
- **Connexion PDO** : la classe `Database` crée une seule connexion (mode exception, `utf8mb4`, vraies requêtes préparées) et la réutilise. Les paramètres viennent du fichier `.env`.
- **TicketRepository (MySQL)** : `findAll()`, `findById()`, `findByUserId()`, `create()`, `update()`, `delete()`, toutes avec des requêtes préparées. Les lignes SQL sont transformées en objets `Ticket` (mapping).
- **UserRepository** : `findByEmail()`, `findById()`, `create()`, `delete()`. Une ligne de la table devient un objet `Client`, `Technician` ou `Administrator` selon son rôle.
- **TicketService** : description d'au moins 10 caractères, priorité autorisée, auteur existant dans la base, statut `ouvert` à la création, changement de statut (ouvert, en cours, fermé ; un ticket fermé ne change plus), règles des droits.
- **Authentification** : formulaire de connexion, vérification avec `password_verify()`, session régénérée après la connexion, pages privées protégées, déconnexion.
- **Sécurité** : requêtes préparées, échappement HTML avec `htmlspecialchars()`, jeton CSRF sur tous les formulaires, contrôle des droits côté serveur, méthode POST obligatoire pour les modifications.
- **Interface web** avec Bootstrap 5 : liste des tickets, création, détail, changement de statut.

### Droits par rôle

| Action | user (client) | technician | admin |
|---|---|---|---|
| Voir ses propres tickets | oui | oui | oui |
| Voir les tickets des autres | non (erreur 403) | oui | oui |
| Créer un ticket | oui | oui | oui |
| Changer le statut d'un ticket | non | oui | oui |

### Tests de sécurité réalisés

| Test du TP | Résultat |
|---|---|
| Titre contenant une apostrophe | Enregistré et affiché correctement (`tests/security.php`) |
| Injection SQL dans un champ (`x' OR '1'='1'; DROP TABLE tickets; --`) | Enregistrée comme du simple texte, la table existe toujours |
| Formulaire sans jeton CSRF | Refusé (erreur 403) |
| Formulaire avec un jeton incorrect | Refusé (erreur 403) |
| Titre contenant des balises HTML (`<script>`) | Affiché comme du texte, jamais exécuté |
| Accès au ticket d'un autre utilisateur (en changeant l'id dans l'URL) | Refusé (erreur 403) |
| Modification sans être connecté | Redirection vers `login.php` |
| Appel de `ticket-create.php` ou `logout.php` en GET | Refusé (erreur 405) |
| Identifiant de ticket inexistant | Erreur 404 « Ticket introuvable » |

## Choix de conception

- **`Utilisateur` renommé en `User`** pour suivre les noms demandés au Jour 2. Le prénom et le nom sont regroupés dans une seule propriété `name` (par exemple « Livai Ackerman »), comme dans l'énoncé.
- **User est abstraite** : un utilisateur est toujours un client ou un technicien, donc on ne doit pas pouvoir créer un `User` « générique ».
- **Propriétés de User en `protected`** : elles sont communes aux classes enfants et restent inaccessibles depuis l'extérieur. Les autres propriétés restent `private`.
- **`getDisplayName()`** est écrite une seule fois dans User mais utilise `getRole()`, donc elle affiche « Livai Ackerman (Client) » ou « Erwin Smith (Technicien) » selon l'objet.
- **Le créateur du ticket est obligatoire** (type `User`), alors que le technicien est facultatif (type `?Technician`, `null` tant que personne n'a pris le ticket).
- **Les commentaires** sont un tableau initialisé à `[]`. Un commentaire connaît son ticket pour pouvoir indiquer son numéro dans la notification.
- **Les valeurs de priorité et d'état restent en français** (basse, normale, haute, critique / ouvert, en_cours, ferme), comme au Jour 1.
- **Les tests utilisent une fonction `verifier()`** plutôt que `assert()`, car les assertions PHP peuvent être désactivées selon la configuration.

- **Jour 3 : le service dépend de l'interface** `TicketRepositoryInterface` et pas directement du repository en mémoire, pour pouvoir le remplacer par un repository MySQL au Jour 4 sans toucher au service.
- **Jour 3 : l'id d'un nouveau ticket** était calculé par le service (plus grand id existant + 1). **Depuis le Jour 4**, le service crée le ticket avec l'id `0` et c'est le repository qui lui donne son vrai id (`AUTO_INCREMENT` de MySQL, ou prochain id libre en mémoire) grâce à `Ticket::assignId()`.

- **Jour 4 : `TicketRepository` implémente la même interface** que le repository en mémoire. Le service fonctionne avec les deux sans être modifié : c'est l'intérêt de dépendre d'une interface.
- **Valeurs en français dans la base** (`ouvert`, `en_cours`, `ferme`, `basse`...) au lieu des valeurs anglaises du script d'exemple du TP, pour correspondre à l'enum `TicketStatus` et à la validation du Ticket déjà en place. Le statut `waiting` du TP n'a pas été ajouté car il n'existe pas dans le modèle.
- **Prénom et nom séparés dans la table `users`** (demandé par le TP), mais une seule propriété `name` dans l'objet `User` (choix du Jour 2) : le repository assemble les deux.
- **Colonne `speciality`** ajoutée à la table `users`, car la classe `Technician` a une spécialité. Classe **`Administrator`** ajoutée pour le rôle `admin`.
- **Le repository reçoit la connexion PDO** dans son constructeur au lieu de la créer lui-même : une seule connexion pour toute l'application.
- **Les règles des droits sont dans le service** (`canAccess()`, `canChangeStatus()`), et les pages passent par le contrôleur : aucune page ne contient de SQL.
- **Le demandeur d'un nouveau ticket est toujours l'utilisateur connecté** (lu dans la session), jamais une valeur envoyée par le formulaire.
- **Même message d'erreur** pour un e-mail inconnu et un mauvais mot de passe, pour ne pas révéler quels comptes existent.

Le détail des relations est expliqué dans `docs/relations-objets.md`, le diagramme dans `docs/diagramme-classes.md` et la base de données dans `docs/base-de-donnees.md`. Les réponses aux questions de recul du Jour 4 sont dans `docs/bilan-jour-4.md`.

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

## Limites connues et fonctionnalités non terminées

- Les commentaires et le technicien affecté existent dans les objets (Jour 2) mais ne sont pas encore enregistrés dans la base : il n'y a pas encore de tables `comments` ni de colonne pour le technicien.
- Pas de modification du titre ou de la description depuis l'interface web (la méthode `update()` du repository existe et est testée).
- Bootstrap est chargé depuis un CDN : sans connexion internet, les pages s'affichent sans mise en forme.
- `public/index.php` reste le scénario du Jour 3 en ligne de commande ; l'entrée web est `public/login.php`.
- `displayNotification()` est une fonction et pas une classe, donc elle n'est pas chargée par l'autoloader et garde un `require_once`.

## Avancement du module

- [x] Jour 1 : classes, objets, propriétés et méthodes
- [x] Jour 2 : relations, héritage, interfaces et polymorphisme
- [x] Jour 3 : architecture en couches, namespaces, autoloading et Composer
- [x] Jour 4 : MySQL, PDO, repositories et sécurisation
- [ ] Jour 5 : tests, livraison et soutenance

## Auteur

Nassim Khial
