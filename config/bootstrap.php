<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Controllers\TicketController;
use App\Database\Database;
use App\Entities\TicketStatus;
use App\Repositories\TicketRepository;
use App\Repositories\UserRepository;
use App\Security\Auth;
use App\Services\AuthService;
use App\Services\TicketService;

// Les erreurs ne sont jamais affichées à l'utilisateur : elles vont dans le journal du serveur
ini_set('display_errors', '0');

// Toute erreur imprévue (base indisponible, bug...) : détail dans le journal, page simple pour l'utilisateur
set_exception_handler(function (Throwable $exception): void {
    error_log((string) $exception);
    http_response_code(500);
    require __DIR__ . '/../templates/error.php';
});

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

// Badge Bootstrap d'un statut : la couleur aide, mais le texte reste toujours affiché
function statusBadge(TicketStatus $status): string
{
    $badges = [
        'ouvert' => ['Ouvert', 'text-bg-primary'],
        'en_cours' => ['En cours', 'text-bg-warning'],
        'ferme' => ['Fermé', 'text-bg-success'],
    ];

    [$label, $class] = $badges[$status->value];

    return '<span class="badge ' . $class . '">' . e($label) . '</span>';
}

// Badge Bootstrap d'une priorité
function priorityBadge(string $priority): string
{
    $badges = [
        'basse' => ['Basse', 'text-bg-secondary'],
        'normale' => ['Normale', 'text-bg-info'],
        'haute' => ['Haute', 'text-bg-warning'],
        'critique' => ['Critique', 'text-bg-danger'],
    ];

    [$label, $class] = $badges[$priority] ?? [$priority, 'text-bg-light'];

    return '<span class="badge ' . $class . '">' . e($label) . '</span>';
}

// Assemblage des couches, une seule fois pour toutes les pages
$pdo = Database::getConnection();
$userRepository = new UserRepository($pdo);
$ticketService = new TicketService(new TicketRepository($pdo, $userRepository), $userRepository);
$ticketController = new TicketController($ticketService);
$authService = new AuthService($userRepository);
