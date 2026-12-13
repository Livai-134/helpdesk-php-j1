<?php

require_once __DIR__ . '/../config/bootstrap.php';

use App\Security\Auth;
use App\Security\Csrf;

// Une création modifie les données : seulement en POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Methode non autorisee.');
}

$currentUser = Auth::requireLogin();
Csrf::check();

// Le demandeur est toujours l'utilisateur connecté, jamais une valeur envoyée par le formulaire
$requester = $userRepository->findById($currentUser['id']);

// L'utilisateur de la session n'existe plus dans la base (compte supprimé ou base réinitialisée)
if ($requester === null) {
    Auth::logout();
    header('Location: login.php');
    exit;
}

$result = $ticketController->create(
    postValue('title'),
    postValue('description'),
    $requester,
    postValue('priority')
);

if ($result['success']) {
    $_SESSION['flash_message'] = 'Ticket créé avec succès.';
    header('Location: ticket.php?id=' . $result['ticket']->getId());
} else {
    // On garde ce que l'utilisateur a tapé pour qu'il n'ait pas tout à ressaisir
    $_SESSION['flash_error'] = $result['error'];
    $_SESSION['old'] = [
        'title' => postValue('title'),
        'description' => postValue('description'),
        'priority' => postValue('priority'),
    ];
    header('Location: tickets.php');
}
exit;
