<?php

require_once __DIR__ . '/../config/bootstrap.php';

use App\Security\Auth;
use App\Security\Csrf;

// La déconnexion modifie l'état de la session : seulement en POST, avec le jeton CSRF
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Methode non autorisee.');
}

Csrf::check();
Auth::logout();

header('Location: login.php');
exit;
