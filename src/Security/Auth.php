<?php

namespace App\Security;

class Auth
{
    public static function startSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start([
                'cookie_httponly' => true,
                'cookie_samesite' => 'Lax',
            ]);
        }
    }

    // Après une connexion réussie : nouvel identifiant de session et seulement les infos utiles
    public static function login(array $user): void
    {
        self::startSession();
        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'firstname' => $user['firstname'],
            'lastname' => $user['lastname'],
            'email' => $user['email'],
            'role' => $user['role'],
        ];
    }

    public static function logout(): void
    {
        self::startSession();
        $_SESSION = [];
        session_destroy();
    }

    public static function user(): ?array
    {
        self::startSession();

        return $_SESSION['user'] ?? null;
    }

    // À appeler en haut de chaque page privée : sans connexion, retour à la page de login
    public static function requireLogin(): array
    {
        $user = self::user();

        if ($user === null) {
            header('Location: login.php');
            exit;
        }

        return $user;
    }
}
