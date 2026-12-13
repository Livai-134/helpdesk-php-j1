# Base de données - Jour 4

Le script de création est `database/schema.sql`. Il crée la base `helpdesk` (jeu de caractères `utf8mb4`) et deux tables en moteur InnoDB.

## Structure des tables

### Table `users`

| Colonne | Type | Contraintes |
|---|---|---|
| id | INT UNSIGNED | clé primaire, AUTO_INCREMENT |
| firstname | VARCHAR(100) | NOT NULL |
| lastname | VARCHAR(100) | NOT NULL |
| email | VARCHAR(190) | NOT NULL, UNIQUE |
| password | VARCHAR(255) | NOT NULL (hash du mot de passe) |
| role | ENUM('user', 'technician', 'admin') | NOT NULL, 'user' par défaut |
| speciality | VARCHAR(100) | NULL (seulement pour les techniciens) |
| created_at | DATETIME | NOT NULL, date du jour par défaut |

### Table `tickets`

| Colonne | Type | Contraintes |
|---|---|---|
| id | INT UNSIGNED | clé primaire, AUTO_INCREMENT |
| title | VARCHAR(180) | NOT NULL |
| description | TEXT | NOT NULL |
| priority | ENUM('basse', 'normale', 'haute', 'critique') | NOT NULL, 'normale' par défaut |
| status | ENUM('ouvert', 'en_cours', 'ferme') | NOT NULL, 'ouvert' par défaut |
| user_id | INT UNSIGNED | NOT NULL, clé étrangère vers `users.id` |
| created_at | DATETIME | NOT NULL, date du jour par défaut |
| updated_at | DATETIME | NOT NULL, mise à jour automatique à chaque modification |

Index : `status`, `user_id` et `created_at`, pour accélérer les recherches et les tris les plus fréquents.

## Relation entre les tables

```mermaid
erDiagram
    USERS ||--o{ TICKETS : "crée"
    USERS {
        int id PK
        string email UK
        string role
    }
    TICKETS {
        int id PK
        int user_id FK
        string status
    }
```

Un utilisateur peut créer plusieurs tickets, et chaque ticket appartient à un seul utilisateur.

## Clés et contraintes

- **Clés primaires** : `users.id` et `tickets.id`. Elles identifient chaque ligne de façon unique et sont générées par MySQL (`AUTO_INCREMENT`).
- **Clé étrangère** : `tickets.user_id` référence `users.id` (contrainte `fk_ticket_user`). Elle garantit qu'un ticket est toujours rattaché à un utilisateur qui existe vraiment.
- **`ON DELETE RESTRICT`** : on ne peut pas supprimer un utilisateur qui a encore des tickets, sinon ces tickets n'auraient plus de demandeur.
- **E-mail unique** : l'e-mail sert d'identifiant de connexion. Si deux comptes avaient le même e-mail, on ne saurait pas lequel se connecte.
- **Mot de passe** : la colonne contient le hash produit par `password_hash()` (il commence par `$2y$`), jamais le mot de passe en clair.
- **ENUM** : la priorité, le statut et le rôle n'acceptent que les valeurs prévues. Les valeurs de priorité et de statut sont en français pour correspondre au code PHP du projet (enum `TicketStatus`).

## Pourquoi un ticket ne peut pas être créé sans utilisateur

`user_id` est `NOT NULL` et c'est une clé étrangère. Sans utilisateur, on ne saurait pas qui a fait la demande, à qui répondre, ni qui a le droit de consulter le ticket.

## Tests réalisés sur la base

| Test | Résultat obtenu |
|---|---|
| Insérer un utilisateur de test | OK, il reçoit l'id 1 |
| Insérer un ticket pour cet utilisateur | OK, le statut vaut `ouvert` par défaut |
| Vérifier que le ticket apparaît dans la table | OK |
| Insérer un ticket avec `user_id = 999` (utilisateur inexistant) | Refusé : `Cannot add or update a child row: a foreign key constraint fails` |
| Créer deux utilisateurs avec le même e-mail | Refusé : `Duplicata du champ 'test@helpdesk.test' pour la clef 'users.email'` |
| Vérifier le moteur des tables | `users` et `tickets` sont en InnoDB |
