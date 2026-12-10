# Helpdesk

Projet POO avec PHP 8 - IPSSI Montpellier

## Présentation

Le Helpdesk est une application interne de gestion des incidents informatiques. Un client signale un problème (ordinateur en panne, Wi-Fi, messagerie...), un ticket est créé, un technicien le prend en charge, des commentaires sont échangés, puis le ticket est fermé.

Il n'y a pas encore de base de données : les objets sont créés directement dans le code PHP et l'application s'exécute en ligne de commande.

## Organisation du dépôt (branches)

| Branche | Contenu |
|---|---|
| `j1` | Version figée à la fin du Jour 1 (classes et objets) |
| `j2` | Travail du Jour 2 (relations, héritage, interfaces, polymorphisme) |
| `main` | Toujours la dernière version du projet |

## Prérequis

- PHP 8.4 (version utilisée : PHP 8.4.28, celle de WampServer)
- Composer (pour l'autoloading)
- Un terminal (PowerShell)
- Git

## Installation

Après avoir cloné le dépôt, il faut générer l'autoloader de Composer (le dossier `vendor/` n'est pas versionné) :

```
composer dump-autoload
```

(ou `php composer.phar dump-autoload` si Composer n'est pas dans le PATH)

## Lancer le projet

Scénario complet du Jour 3 (architecture en couches) :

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
|-- public/
|   |-- index.php                 (point d'entrée du Jour 3)
|-- src/
|   |-- Entities/                 (objets métier)
|   |   |-- User.php
|   |   |-- Client.php
|   |   |-- Technician.php
|   |   |-- Ticket.php
|   |   |-- Comment.php
|   |   |-- TicketStatus.php        (enum des statuts)
|   |-- Repositories/             (accès aux données)
|   |   |-- TicketRepositoryInterface.php
|   |   |-- InMemoryTicketRepository.php
|   |-- Services/                 (règles métier)
|   |   |-- TicketService.php
|   |   |-- displayNotification.php
|   |-- Controllers/              (coordination)
|   |   |-- TicketController.php
|   |-- Interfaces/
|   |   |-- NotifiableInterface.php
|   |-- Exceptions/
|   |   |-- TicketNotFoundException.php
|-- examples/
|-- tests/
|-- docs/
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
- **L'id d'un nouveau ticket** est calculé par le service (plus grand id existant + 1), car pour l'instant il n'y a pas de base de données pour le générer.

Le détail des relations est expliqué dans `docs/relations-objets.md` et le diagramme dans `docs/diagramme-classes.md`.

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

## Limites connues

- Les tickets sont stockés en mémoire : ils disparaissent à la fin du script (la base MySQL arrive au Jour 4).
- La priorité est encore une chaîne de caractères (on pourrait aussi en faire une enum).
- `displayNotification()` est une fonction et pas une classe, donc elle n'est pas chargée par l'autoloader et garde un `require_once`.

## Avancement du module

- [x] Jour 1 : classes, objets, propriétés et méthodes
- [x] Jour 2 : relations, héritage, interfaces et polymorphisme
- [x] Jour 3 : architecture en couches, namespaces, autoloading et Composer
- [ ] Jour 4 : MySQL, PDO, repositories et sécurisation
- [ ] Jour 5 : tests, livraison et soutenance

## Auteur

Nassim Khial
