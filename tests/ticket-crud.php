<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/outils.php';

use App\Database\Database;
use App\Entities\Ticket;
use App\Entities\TicketStatus;
use App\Repositories\TicketRepository;
use App\Repositories\UserRepository;

echo "===== Tests CRUD des tickets (MySQL) =====" . PHP_EOL;

$pdo = Database::getConnection();
$users = new UserRepository($pdo);
$tickets = new TicketRepository($pdo, $users);

// 1. Un utilisateur de test (e-mail unique grâce à time())
$email = 'test.crud.' . time() . '@helpdesk.test';
$userId = $users->create('Test', 'Crud', $email, password_hash('Test123!', PASSWORD_DEFAULT));
$user = $users->findById($userId);
verifier($user !== null, "L'utilisateur de test est créé");

// 2. Créer un ticket pour cet utilisateur (id 0 : c'est MySQL qui donnera le vrai id)
$ticket = new Ticket(0, "Imprimante en panne", "L'imprimante du 2e étage n'imprime plus.", "normale", TicketStatus::OPEN, $user);
$ticketId = $tickets->create($ticket);
verifier($ticketId > 0 && $ticket->getId() === $ticketId, "Le ticket est créé avec l'id " . $ticketId);

// 3 et 4. Le ticket existe dans MySQL et on le récupère par son id
$found = $tickets->findById($ticketId);
verifier($found !== null && $found->getTitle() === "Imprimante en panne", "Le ticket est retrouvé par son id");
verifier($found->getCreator()->getId() === $userId, "Le créateur du ticket est le bon utilisateur");
verifier(count($tickets->findByUserId($userId)) === 1, "findByUserId() retrouve le ticket de l'utilisateur");

// 5. Modifier le titre et la priorité
$found->changeTitle("Imprimante du 2e étage hors service");
$found->changePriority("haute");
$tickets->update($found);

// 6. Les modifications sont bien enregistrées
$updated = $tickets->findById($ticketId);
verifier($updated->getTitle() === "Imprimante du 2e étage hors service", "Le nouveau titre est enregistré");
verifier($updated->getPriority() === "haute", "La nouvelle priorité est enregistrée");

// 7 et 8. Supprimer le ticket, puis vérifier qu'il n'existe plus
verifier($tickets->delete($ticketId), "Le ticket est supprimé");
verifier($tickets->findById($ticketId) === null, "Le ticket n'est plus dans la base");

// 9. Un identifiant inexistant
verifier($tickets->findById(999999) === null, "Un identifiant inexistant retourne null");

// Nettoyage : on supprime l'utilisateur de test
$users->delete($userId);