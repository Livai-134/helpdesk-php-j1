<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Controllers\TicketController;
use App\Database\Database;
use App\Repositories\TicketRepository;
use App\Repositories\UserRepository;
use App\Security\Auth;
use App\Services\AuthService;
use App\Services\TicketService;

Auth::startSession();

// Échappe une valeur avant de l'afficher dans le HTML (protection XSS)
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

// Lit un champ du formulaire en refusant tout ce qui n'est pas du texte
function postValue(string $key): string
{
    $value = $_POST[$key] ?? '';

    return is_string($value) ? $value : '';
}

// Assemblage des couches, une seule fois pour toutes les pages
$pdo = Database::getConnection();
$userRepository = new UserRepository($pdo);
$ticketService = new TicketService(new TicketRepository($pdo, $userRepository), $userRepository);
$ticketController = new TicketController($ticketService);
$authService = new AuthService($userRepository);
