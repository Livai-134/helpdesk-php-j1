<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Helpdesk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="tickets.php">Helpdesk</a>
        <?php if (isset($currentUser)): ?>
            <a class="nav-link text-white me-auto" href="tickets.php">Liste des tickets</a>
            <form method="POST" action="logout.php" class="d-flex align-items-center gap-3">
                <span class="text-white">
                    <?= e($currentUser['firstname'] . ' ' . $currentUser['lastname']) ?>
                    (<?= e($currentUser['role']) ?>)
                </span>
                <input type="hidden" name="csrf_token" value="<?= e(\App\Security\Csrf::token()) ?>">
                <button class="btn btn-outline-light btn-sm">Déconnexion</button>
            </form>
        <?php endif; ?>
    </div>
</nav>
<main class="container">
