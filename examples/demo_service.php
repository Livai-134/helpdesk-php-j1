<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../tests/outils.php';

use App\Entities\Client;
use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;
use App\Entities\TicketStatus;

echo "===== Demo du service de tickets =====" . PHP_EOL;

$ticketService = new TicketService(new InMemoryTicketRepository());
$livai = new Client(1, "Livai Ackerman", "livai.ackerman@helpdesk.test");

// 1. Creer un ticket valide
$ticket = $ticketService->createTicket('Ordinateur en panne', 'Le poste ne demarre plus.', $livai);

// 2. Il est bien enregistre, ouvert et lie au demandeur
verifier($ticketService->getTicket($ticket->getId()) === $ticket, "Le ticket est enregistré");
verifier($ticket->getStatus() === TicketStatus::OPEN, "Le statut initial est ouvert");
verifier($ticket->getCreator() === $livai, "Le demandeur est Livai");

// 3 et 4. Un titre vide est refuse
try {
    $ticketService->createTicket('   ', 'Description', $livai);
    verifier(false, "Un titre vide doit être refusé");
} catch (InvalidArgumentException $e) {
    verifier(true, "Titre vide refusé : " . $e->getMessage());
}

// Une description vide est refusee aussi
try {
    $ticketService->createTicket('Imprimante', '', $livai);
    verifier(false, "Une description vide doit être refusée");
} catch (InvalidArgumentException $e) {
    verifier(true, "Description vide refusée : " . $e->getMessage());
}

// 5 et 6. Fermer un ticket ouvert
$ticketService->closeTicket($ticket->getId());
verifier($ticket->getStatus() === TicketStatus::CLOSED, "Le ticket est maintenant fermé");

// 7 et 8. Le fermer une deuxieme fois est refuse
try {
    $ticketService->closeTicket($ticket->getId());
    verifier(false, "Une deuxième fermeture doit être refusée");
} catch (RuntimeException $e) {
    verifier(true, "Deuxième fermeture refusée : " . $e->getMessage());
}

// 9 et 10. Consulter un ticket qui n'existe pas
try {
    $ticketService->getTicket(999);
    verifier(false, "Le ticket 999 ne doit pas exister");
} catch (RuntimeException $e) {
    verifier(true, "Ticket inexistant signalé : " . $e->getMessage());
}

// Suppression
$ticket2 = $ticketService->createTicket('Problème de messagerie', 'Outlook ne s\'ouvre plus.', $livai);
verifier($ticket2->getId() === 2, "Le deuxième ticket a l'id 2");

$ticketService->deleteTicket(2);
verifier(count($ticketService->getAllTickets()) === 1, "Après suppression, il reste 1 ticket");

try {
    $ticketService->deleteTicket(2);
    verifier(false, "Supprimer un ticket inexistant doit être refusé");
} catch (RuntimeException $e) {
    verifier(true, "Suppression d'un ticket inexistant refusée : " . $e->getMessage());
}
