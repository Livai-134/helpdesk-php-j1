<?php

require_once __DIR__ . '/../config/bootstrap.php';

use App\Security\Auth;
use App\Security\Csrf;

$currentUser = Auth::requireLogin();

$id = (int) ($_GET['id'] ?? 0);
$result = $ticketController->showFor($id, $currentUser);

$message = $_SESSION['flash_message'] ?? null;
$error = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_message'], $_SESSION['flash_error']);

if (!$result['success']) {
    http_response_code($result['code']);
}

require __DIR__ . '/../templates/header.php';
?>
<p><a href="tickets.php">&larr; Retour aux tickets</a></p>

<?php if (!$result['success']): ?>
    <div class="alert alert-danger"><?= e($result['error']) ?></div>
<?php else: ?>
    <?php $ticket = $result['ticket']; ?>

    <?php if ($message !== null): ?>
        <div class="alert alert-success"><?= e($message) ?></div>
    <?php endif; ?>
    <?php if ($error !== null): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <h1 class="h4">Ticket #<?= $ticket->getId() ?> : <?= e($ticket->getTitle()) ?></h1>
            <p class="text-muted mb-3">Demandé par <?= e($ticket->getCreator()->getDisplayName()) ?></p>

            <p><?= nl2br(e($ticket->getDescription())) ?></p>

            <p>
                Priorité : <strong><?= e($ticket->getPriority()) ?></strong><br>
                Statut : <span class="badge text-bg-secondary"><?= e($ticket->getStatus()->value) ?></span>
            </p>

            <?php if ($currentUser['role'] === 'technician' || $currentUser['role'] === 'admin'): ?>
                <form method="POST" action="ticket-status.php" class="d-flex gap-2">
                    <input type="hidden" name="csrf_token" value="<?= e(Csrf::token()) ?>">
                    <input type="hidden" name="id" value="<?= $ticket->getId() ?>">
                    <button class="btn btn-warning" name="status" value="en_cours">Passer en cours</button>
                    <button class="btn btn-success" name="status" value="ferme">Fermer le ticket</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>
<?php require __DIR__ . '/../templates/footer.php'; ?>
