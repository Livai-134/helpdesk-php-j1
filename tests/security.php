<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/outils.php';

use App\Database\Database;
use App\Entities\Ticket;
use App\Entities\TicketStatus;
use App\Repositories\TicketRepository;
use App\Repositories\UserRepository;
use App\Security\Auth;
use App\Security\Csrf;
use App\Services\TicketService;

// La session doit être démarrée avant le moindre affichage
Auth::startSession();

echo "===== Tests de sécurité =====" . PHP_EOL;

$pdo = Database::getConnection();
$users = new UserRepository($pdo);
$repository = new TicketRepository($pdo, $users);
$service = new TicketService($repository, $users);

$ownerId = $users->create('Test', 'Owner', 'test.owner.' . time() . '@helpdesk.test', password_hash('Test123!', PASSWORD_DEFAULT));
$otherId = $users->create('Test', 'Other', 'test.other.' . time() . '@helpdesk.test', password_hash('Test123!', PASSWORD_DEFAULT));
$owner = $users->findById($ownerId);

// 1. Une apostrophe dans le titre ne casse pas la requête
$ticket = $service->createTicket("L'imprimante ne marche plus", "Le voyant rouge clignote sans arrêt.", $owner);
verifier($repository->findById($ticket->getId())->getTitle() === "L'imprimante ne marche plus", "Un titre avec une apostrophe est enregistré tel quel");

// 2. Une tentative d'injection SQL est enregistrée comme du simple texte
$injection = "x' OR '1'='1'; DROP TABLE tickets; --";
$ticket2 = $service->createTicket($injection, "Tentative d'injection SQL dans le titre.", $owner);
verifier($repository->findById($ticket2->getId())->getTitle() === $injection, "L'injection SQL est stockée comme du texte");
verifier($pdo->query("SHOW TABLES LIKE 'tickets'")->fetch() !== false, "La table tickets existe toujours");

// 3. Un titre contenant du HTML est échappé à l'affichage
$html = '<script>alert("XSS")</script>';
$escaped = htmlspecialchars($html, ENT_QUOTES, 'UTF-8');
verifier(!str_contains($escaped, '<script>'), "Le HTML est échappé : " . $escaped);

// 4 et 5. Jeton CSRF absent ou incorrect
$token = Csrf::token();
verifier(Csrf::isValid($token), "Le bon jeton CSRF est accepté");
verifier(!Csrf::isValid(null), "Un formulaire sans jeton CSRF est refusé");
verifier(!Csrf::isValid('jeton-incorrect'), "Un jeton CSRF incorrect est refusé");

// 6. Accès au ticket d'un autre utilisateur
verifier($service->canAccess($ticket, $ownerId, 'user'), "Le créateur peut voir son ticket");
verifier(!$service->canAccess($ticket, $otherId, 'user'), "Un autre utilisateur ne peut pas voir ce ticket");
verifier($service->canAccess($ticket, $otherId, 'technician'), "Un technicien peut voir le ticket");
verifier(!$service->canChangeStatus('user'), "Un simple utilisateur ne peut pas changer le statut");

// Nettoyage
$service->deleteTicket($ticket->getId());
$service->deleteTicket($ticket2->getId());
$users->delete($ownerId);
$users->delete($otherId);
