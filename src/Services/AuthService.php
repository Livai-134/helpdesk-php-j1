<?php

namespace App\Services;

use App\Repositories\UserRepository;

class AuthService
{
    public function __construct(
        private UserRepository $users
    ) {
    }

    // Retourne l'utilisateur si l'e-mail et le mot de passe sont bons, sinon null
    public function authenticate(string $email, string $password): ?array
    {
        $user = $this->users->findByEmail(trim($email));

        if ($user === null) {
            return null;
        }

        // On ne compare jamais le mot de passe avec le hash : password_verify() s'en charge
        if (!password_verify($password, $user['password'])) {
            return null;
        }

        return $user;
    }
}
