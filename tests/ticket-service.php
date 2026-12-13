<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/outils.php';

use App\Controllers\TicketController;
use App\Database\Database;
use App\Entities\Client;
use App\Entities\TicketStatus;
use App\Repositories\TicketRepository;
use App\Repositories\UserRepository;
use App\Services\TicketService;

echo "===== Tests du service Ticket (MySQL) =====" . PHP_EOL;

// Assemblage des couches : PDO -> repositories -> service -> contrôleur
$pdo = Database::getConnection();
$users = new UserRepository($pdo);
$repository = new TicketRepository($pdo, $users);
$service = new TicketService($repository, $users);
$controller = new TicketController($service);

$userId = $users->create('Test', 'Service', 'test.service.' . time() . '@helpdesk.test', password_hash('Test123!', PASSWORD_DEFAULT));
$user = $users->findById($userId);

// 1. Création avec des données valides (en passant par le contrôleur)
$result = $controller->create("Souris sans fil HS", "La souris ne répond plus malgré des piles neuves.", $user, "basse");
verifier($result['success'] === true, "Un ticket valide est créé");
$ticketId = $result['ticket']->getId();

// 2. Le ticket est bien présent dans MySQL, avec le statut ouvert
$fromDatabase = $repository->findById($ticketId);
verifier($fromDatabase !== null, "Le ticket est présent dans la base");
verifier($fromDatabase->getStatus() === TicketStatus::OPEN, "Un nouveau ticket a le statut ouvert");

// 3. Titre vide
$result = $controller->create("   ", "Description suffisamment longue.", $user);
verifier($result['success'] === false, "Un titre vide est refusé : " . $result['error']);

// 4. Description trop courte
$result = $controller->create("Écran", "Cassé", $user);
verifier($result['success'] === false, "Une description trop courte est refusée : " . $result['error']);

// 5. Priorité inconnue
$result = $controller->create("Clavier", "Plusieurs touches ne marchent plus.", $user, "urgente++");
verifier($result['success'] === false, "Une priorité inconnue est refusée : " . $result['error']);

// 6. Utilisateur qui n'existe pas dans la base
$fantome = new Client(999999, "Utilisateur Fantome", "fantome@helpdesk.test");
$result = $controller->create("Ticket fantôme", "Ce ticket ne doit pas être créé.", $fantome);
verifier($result['success'] === false, "Un utilisateur inexistant est refusé : " . $result['error']);

// 7. Récupération des tickets de l'utilisateur
verifier(count($service->getTicketsForUser($userId)) === 1, "L'utilisateur a bien 1 ticket");

// 8. Changement de statut
$service->changeStatus($ticketId, TicketStatus::IN_PROGRESS);
verifier($repository->findById($ticketId)->getStatus() === TicketStatus::IN_PROGRESS, "Le statut passe à en cours");

$service->changeStatus($ticketId, TicketStatus::CLOSED);
verifier($repository->findById($ticketId)->getStatus() === TicketStatus::CLOSED, "Le statut passe à fermé");

try {
    $service->changeStatus($ticketId, TicketStatus::IN_PROGRESS);
    verifier(false, "Un ticket fermé ne peut plus changer de statut");
} catch (RuntimeException $e) {
    verifier(true, "Un ticket fermé ne peut plus changer de statut");
}

// Nettoyage
$service->deleteTicket($ticketId);
$users->delete($userId);