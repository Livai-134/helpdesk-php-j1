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
- Un terminal (PowerShell)
- Git

## Lancer le projet

Depuis le dossier du projet :

```
php index.php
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
|-- src/
|   |-- Entity/
|   |   |-- User.php
|   |   |-- Client.php
|   |   |-- Technician.php
|   |   |-- Ticket.php
|   |   |-- Comment.php
|   |-- Contract/
|   |   |-- NotifiableInterface.php
|   |-- Service/
|       |-- displayNotification.php
|-- examples/
|   |-- demo_relations.php
|   |-- demo_inheritance.php
|   |-- demo_polymorphism.php
|-- tests/
|   |-- outils.php
|   |-- TicketTest.php
|   |-- UserTest.php
|   |-- NotificationTest.php
|   |-- test-ticket.php
|   |-- test-methods.php
|   |-- test-encapsulation.php
|-- docs/
|   |-- modelisation.md
|   |-- diagramme-classes.md
|   |-- relations-objets.md
|   |-- bilan-j1.md
|   |-- bilan-jour-2.md
|-- index.php
|-- README.md
```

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

## Choix de conception

- **`Utilisateur` renommé en `User`** pour suivre les noms demandés au Jour 2. Le prénom et le nom sont regroupés dans une seule propriété `name` (par exemple « Livai Ackerman »), comme dans l'énoncé.
- **User est abstraite** : un utilisateur est toujours un client ou un technicien, donc on ne doit pas pouvoir créer un `User` « générique ».
- **Propriétés de User en `protected`** : elles sont communes aux classes enfants et restent inaccessibles depuis l'extérieur. Les autres propriétés restent `private`.
- **`getDisplayName()`** est écrite une seule fois dans User mais utilise `getRole()`, donc elle affiche « Livai Ackerman (Client) » ou « Erwin Smith (Technicien) » selon l'objet.
- **Le créateur du ticket est obligatoire** (type `User`), alors que le technicien est facultatif (type `?Technician`, `null` tant que personne n'a pris le ticket).
- **Les commentaires** sont un tableau initialisé à `[]`. Un commentaire connaît son ticket pour pouvoir indiquer son numéro dans la notification.
- **Les valeurs de priorité et d'état restent en français** (basse, normale, haute, critique / ouvert, en_cours, ferme), comme au Jour 1.
- **Les tests utilisent une fonction `verifier()`** plutôt que `assert()`, car les assertions PHP peuvent être désactivées selon la configuration.

Le détail des relations est expliqué dans `docs/relations-objets.md` et le diagramme dans `docs/diagramme-classes.md`.

## Difficultés rencontrées

### Jour 1

- La commande `php` n'était pas reconnue dans le terminal : PHP était installé avec Wamp mais pas dans le PATH. J'ai ajouté le dossier `C:\wamp64\bin\php\php8.4.28` au PATH.
- Après le passage des propriétés en `private`, le premier fichier de test ne marchait plus car il modifiait `$ticket->priority` directement. Je l'ai adapté pour utiliser les getters et `changePriority()`.
- Les messages "LF will be replaced by CRLF" de Git au moment du `git add` : ce ne sont pas des erreurs, Git adapte juste les fins de ligne à Windows.

### Jour 2

- Quand le créateur est devenu obligatoire dans `Ticket`, les tests du Jour 1 ne fonctionnaient plus car ils créaient des tickets sans créateur. J'ai ajouté un client dans chacun d'eux.
- Une classe qui fait `implements NotifiableInterface` a besoin que l'interface soit déjà chargée. J'ai donc mis un `require_once` vers l'interface en haut de `Ticket.php` et `Comment.php`.

## Avancement du module

- [x] Jour 1 : classes, objets, propriétés et méthodes
- [x] Jour 2 : relations, héritage, interfaces et polymorphisme
- [ ] Jour 3 : namespaces, autoloading et Composer
- [ ] Jour 4 : MySQL, PDO, repositories et sécurisation
- [ ] Jour 5 : tests, livraison et soutenance

## Auteur

Nassim Khial
