<?php

namespace App\Security;

class Csrf
{
    // Jeton secret gardé dans la session et recopié dans chaque formulaire
    public static function token(): string
    {
        Auth::startSession();

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    public static function isValid(mixed $token): bool
    {
        Auth::startSession();

        return is_string($token)
            && !empty($_SESSION['csrf_token'])
            && hash_equals($_SESSION['csrf_token'], $token);
    }

    // Bloque la requête si le jeton envoyé est absent ou faux
    public static function check(): void
    {
        if (!self::isValid($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            exit('Requete non autorisee.');
        }
    }
}
