# Diagramme de classes - Jour 2

La version du Jour 1 est conservée dans la branche `j1`.

```mermaid
classDiagram
    class User {
        <<abstract>>
        #int id
        #string name
        #string email
        +__construct(id, name, email)
        +getRole()* string
        +getId() int
        +getName() string
        +getEmail() string
        +getDisplayName() string
        +changeName(newName) void
        +changeEmail(newEmail) void
    }

    class Client {
        +getRole() string
    }

    class Technician {
        -string speciality
        +__construct(id, name, email, speciality)
        +getSpeciality() string
        +getRole() string
    }

    class NotifiableInterface {
        <<interface>>
        +getNotificationMessage() string
    }

    class Ticket {
        -int id
        -string title
        -string description
        -string priority
        -string status
        -User creator
        -Technician assignedTechnician
        -array comments
        +getId() int
        +getTitle() string
        +getCreator() User
        +display() void
        +changeTitle(newTitle) void
        +changePriority(newPriority) void
        +close() void
        +assignTo(technician) void
        +getAssignedTechnician() Technician
        +unassign() void
        +addComment(comment) void
        +getComments() array
        +getNotificationMessage() string
    }

    class Comment {
        -int id
        -Ticket ticket
        -User author
        -string content
        +getId() int
        +getTicket() Ticket
        +getAuthor() User
        +getContent() string
        +getNotificationMessage() string
    }

    User <|-- Client
    User <|-- Technician
    NotifiableInterface <|.. Ticket
    NotifiableInterface <|.. Comment
    Ticket "0..*" --> "1" User : creator
    Ticket "0..*" --> "0..1" Technician : assignedTechnician
    Ticket "1" *-- "0..*" Comment : comments
    Comment "0..*" --> "1" User : author
```

## Lecture du diagramme

- `-` = **private**, `#` = **protected** (accessible dans User et ses classes enfants), `+` = **public**.
- `getRole()*` : méthode abstraite, chaque classe enfant doit l'écrire.
- Flèche avec triangle plein (`<|--`) : héritage (`extends`).
- Flèche en pointillés avec triangle (`<|..`) : implémentation d'une interface (`implements`).
- Flèche simple (`-->`) : association, un objet en connaît un autre.
- Losange plein (`*--`) : composition, le ticket contient et gère ses commentaires.
