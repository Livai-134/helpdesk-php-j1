<?php

namespace App\Repositories;

use App\Entities\Administrator;
use App\Entities\Client;
use App\Entities\Technician;
use App\Entities\User;
use PDO;

class UserRepository
{
    public function __construct(
        private PDO $pdo
    ) {
    }

    // Retourne la ligne complète (avec le hash du mot de passe) : sert à la connexion
    public function findByEmail(string $email): ?array
    {
        $statement = $this->pdo->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $statement->execute(['email' => $email]);

        $user = $statement->fetch();

        return $user ?: null;
    }

    public function findById(int $id): ?User
    {
        $statement = $this->pdo->prepare('SELECT * FROM users WHERE id = :id');
        $statement->execute(['id' => $id]);

        $row = $statement->fetch();

        return $row ? $this->createUser($row) : null;
    }

    public function create(
        string $firstname,
        string $lastname,
        string $email,
        string $passwordHash,
        string $role = 'user',
        ?string $speciality = null
    ): int {
        $statement = $this->pdo->prepare(
            'INSERT INTO users (firstname, lastname, email, password, role, speciality)
             VALUES (:firstname, :lastname, :email, :password, :role, :speciality)'
        );

        $statement->execute([
            'firstname' => $firstname,
            'lastname' => $lastname,
            'email' => $email,
            'password' => $passwordHash,
            'role' => $role,
            'speciality' => $speciality,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function delete(int $id): bool
    {
        $statement = $this->pdo->prepare('DELETE FROM users WHERE id = :id');
        $statement->execute(['id' => $id]);

        return $statement->rowCount() > 0;
    }

    // Transforme une ligne de la table users en objet Client, Technician ou Administrator
    public function createUser(array $row): User
    {
        $id = (int) $row['id'];
        $name = $row['firstname'] . ' ' . $row['lastname'];

        return match ($row['role']) {
            'technician' => new Technician($id, $name, $row['email'], $row['speciality'] ?? 'Support utilisateur'),
            'admin' => new Administrator($id, $name, $row['email']),
            default => new Client($id, $name, $row['email']),
        };
    }
}