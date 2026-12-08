# Relations entre les objets - Jour 2

## Schéma simplifié

```mermaid
classDiagram
    User <|-- Client : est un
    User <|-- Technician : est un
    Ticket --> User : créé par
    Ticket --> Technician : affecté à (0 ou 1)
    Ticket *-- Comment : contient (0..*)
    Comment --> User : écrit par
```

## Analyse des situations

| Situation | Classes | Relation | Pourquoi |
|---|---|---|---|
| Un ticket est créé par un utilisateur | Ticket, User | Association | Le ticket garde une référence vers l'objet User (`private User $creator`). L'utilisateur existe indépendamment du ticket. |
| Un ticket peut être affecté à un technicien | Ticket, Technician | Association facultative | `private ?Technician $assignedTechnician = null`. Le ticket peut ne pas avoir de technicien, et l'affectation peut être retirée avec `unassign()`. |
| Un ticket contient plusieurs commentaires | Ticket, Comment | Composition | Le ticket gère sa propre collection de commentaires (`private array $comments = []`). Un commentaire n'a de sens que rattaché à son ticket. |
| Un technicien est un utilisateur spécialisé | Technician, User | Héritage | Un technicien **est un** utilisateur : il a un id, un nom et un e-mail, plus une spécialité. `class Technician extends User`. |
| Un commentaire est un élément associé à un ticket | Comment, Ticket | Association | Le commentaire connaît son ticket (`private Ticket $ticket`) pour pouvoir afficher son numéro dans la notification. |

## Pourquoi Technician hérite de User, mais pas Ticket

- On peut dire « un technicien **est un** utilisateur » : c'est une vraie spécialisation, donc l'héritage est adapté.
- On ne peut pas dire « un ticket est un utilisateur ». Un ticket **possède** un créateur : c'est une relation entre deux objets, donc une association. Si Ticket héritait de User, un ticket aurait un e-mail et un rôle, ce qui n'a pas de sens.

## Association ou composition ?

- **Association** : un objet connaît un autre objet, mais les deux vivent séparément. Si on supprime un ticket, l'utilisateur qui l'a créé existe toujours.
- **Composition** : un objet contient et gère d'autres objets qui font partie de lui. Les commentaires appartiennent au ticket : c'est le ticket qui les ajoute (`addComment()`) et les fournit (`getComments()`). Sans le ticket, ils n'ont plus de raison d'exister.
