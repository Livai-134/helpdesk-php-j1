<?php

require_once __DIR__ . '/../config/bootstrap.php';

use App\Security\Auth;

// Page d'accueil : la liste des tickets si l'utilisateur est connecté, sinon la page de connexion
if (Auth::user() !== null) {
    header('Location: tickets.php');
} else {
    header('Location: login.php');
}
exit;
