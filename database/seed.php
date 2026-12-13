<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Database\Database;
use App\Repositories\TicketRepository;
use App\Repositories\UserRepository;
use App\Services\TicketService;

$pdo = Database::getConnection();
$users = new UserRepository($pdo);
$service = new TicketService(new TicketRepository($pdo, $users), $users);

// On repart de tables vides (les tickets d'abord, a cause de la cle etrangere)
$pdo->exec('DELETE FROM tickets');
$pdo->exec('DELETE FROM users');

// Mot de passe des comptes de test : seul son hash est enregistre dans la base
$hash = password_hash('Helpdesk123!', PASSWORD_DEFAULT);

$livaiId = $users->create('Livai', 'Ackerman', 'livai.ackerman@helpdesk.test', $hash);
$hangeId = $users->create('Hange', 'Zoe', 'hange.zoe@helpdesk.test', $hash);
$users->create('Erwin', 'Smith', 'erwin.smith@helpdesk.test', $hash, 'technician', 'Réseau');
$users->create('Dot', 'Pixis', 'dot.pixis@helpdesk.test', $hash, 'admin');

$livai = $users->findById($livaiId);
$hange = $users->findById($hangeId);

$service->createTicket('Ordinateur ne démarre plus', 'Le PC du bureau 12 reste sur un écran noir.', $livai, 'haute');
$service->createTicket('Accès à la messagerie impossible', 'Message d\'erreur à l\'ouverture de la boîte mail.', $livai, 'critique');
$service->createTicket('Problème de connexion Wi-Fi', 'Le Wi-Fi se coupe toutes les 5 minutes en salle de réunion.', $hange);

echo "Base remplie : 4 utilisateurs et 3 tickets." . PHP_EOL;
echo "Mot de passe de tous les comptes de test : Helpdesk123!" . PHP_EOL;