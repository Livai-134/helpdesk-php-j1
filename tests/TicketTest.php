<?php

require_once __DIR__ . '/outils.php';
require_once __DIR__ . '/../src/Entity/User.php';
require_once __DIR__ . '/../src/Entity/Client.php';
require_once __DIR__ . '/../src/Entity/Technician.php';
require_once __DIR__ . '/../src/Entity/Ticket.php';
require_once __DIR__ . '/../src/Entity/Comment.php';

echo "===== Tests des relations du Ticket =====" . PHP_EOL;

$client = new Client(1, "Livai Ackerman", "livai.ackerman@helpdesk.test");
$technician = new Technician(2, "Erwin Smith", "erwin.smith@helpdesk.test", "Réseau");

$ticket = new Ticket(
    12,
    "Connexion impossible",
    "Impossible de se connecter au réseau de l'entreprise.",
    "normale",
    "ouvert",
    $client
);

// 1. Le créateur est bien l'utilisateur attendu
verifier($ticket->getCreator() === $client, "Le créateur du ticket est Livai");

// 3. Sans affectation, le technicien vaut null
verifier($ticket->getAssignedTechnician() === null, "Un ticket non affecté n'a pas de technicien (null)");

// 2. Le technicien affecté est bien celui choisi
$ticket->assignTo($technician);
verifier($ticket->getAssignedTechnician() === $technician, "Le technicien affecté est Erwin");

// unassign() retire l'affectation
$ticket->unassign();
verifier($ticket->getAssignedTechnician() === null, "Après unassign(), il n'y a plus de technicien");

// 4. Deux commentaires peuvent être ajoutés
verifier(count($ticket->getComments()) === 0, "Au départ, le ticket n'a aucun commentaire");

$comment1 = new Comment(1, $ticket, $client, "Le câble réseau est bien branché.");
$comment2 = new Comment(2, $ticket, $technician, "Je vérifie le switch de l'étage.");
$ticket->addComment($comment1);
$ticket->addComment($comment2);

// 5. Le nombre de commentaires est correct
verifier(count($ticket->getComments()) === 2, "Le ticket contient 2 commentaires");

// 6. Les commentaires récupérés sont ceux ajoutés, dans l'ordre
$comments = $ticket->getComments();
verifier($comments[0] === $comment1, "Le premier commentaire est le bon");
verifier($comments[1] === $comment2, "Le deuxième commentaire est le bon");

// Le commentaire connaît son auteur et son ticket
verifier($comment2->getAuthor() === $technician, "L'auteur du 2e commentaire est Erwin");
verifier($comment2->getTicket() === $ticket, "Le 2e commentaire appartient bien au ticket 12");

// Un commentaire vide est refusé
try {
    new Comment(3, $ticket, $client, "   ");
    verifier(false, "Un commentaire vide est refusé");
} catch (InvalidArgumentException $e) {
    verifier(true, "Un commentaire vide est refusé");
}
