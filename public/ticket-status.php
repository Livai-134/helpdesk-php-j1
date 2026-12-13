<?php

require_once __DIR__ . '/../config/bootstrap.php';

use App\Security\Auth;
use App\Security\Csrf;

// Un changement de statut modifie les données : seulement en POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Methode non autorisee.');
}

$currentUser = Auth::requireLogin();
Csrf::check();

$id = (int) postValue('id');
$result = $ticketController->changeStatusFor($id, postValue('status'), $currentUser);

if ($result['success']) {
    $_SESSION['flash_message'] = 'Statut mis à jour.';
} else {
    $_SESSION['flash_error'] = $result['error'];
}

header('Location: ticket.php?id=' . $id);
exit;
