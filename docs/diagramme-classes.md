# Diagramme de classes - Jour 1

```mermaid
classDiagram
    class Ticket {
        -int id
        -string title
        -string description
        -string priority
        -string status
        -Utilisateur creator
        +__construct(id, title, description, priority, status, creator)
        +getId() int
        +getTitle() string
        +getDescription() string
        +getPriority() string
        +getStatus() string
        +getCreator() Utilisateur
        +display() void
        +changeTitle(newTitle) void
        +changePriority(newPriority) void
        +close() void
    }

    class Utilisateur {
        -int id
        -string firstName
        -string lastName
        -string email
        +__construct(id, firstName, lastName, email)
        +getId() int
        +getFullName() string
        +getEmail() string
        +changeEmail(newEmail) void
    }

    Ticket "0..*" --> "0..1" Utilisateur : creator
```

## Lecture du diagramme

- `-` veut dire **private** : la propriété n'est pas accessible depuis l'extérieur de la classe.
- `+` veut dire **public** : la méthode peut être appelée depuis un autre fichier.
- La flèche de Ticket vers Utilisateur représente l'association : un ticket connaît l'utilisateur qui l'a créé. Un utilisateur peut avoir créé plusieurs tickets.
