<?php

namespace App\Controllers;

use App\Entities\TicketStatus;
use App\Entities\User;
use App\Exceptions\TicketNotFoundException;
use App\Services\TicketService;
use InvalidArgumentException;
use RuntimeException;

class TicketController
{
    public function __construct(
        private TicketService $ticketService
    ) {
    }

    // Liste de tous les tickets
    public function index(): array
    {
        return $this->ticketService->getAllTickets();
    }

    // Detail d'un ticket
    public function show(int $id): array
    {
        try {
            $ticket = $this->ticketService->getTicket($id);

            return ['success' => true, 'ticket' => $ticket];
        } catch (TicketNotFoundException $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    // Creation d'un ticket
    public function create(string $title, string $description, User $requester, string $priority = 'normale'): array
    {
        try {
            $ticket = $this->ticketService->createTicket($title, $description, $requester, $priority);

            return ['success' => true, 'ticket' => $ticket];
        } catch (InvalidArgumentException $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    // Fermeture d'un ticket
    public function close(int $id): array
    {
        try {
            $ticket = $this->ticketService->closeTicket($id);

            return ['success' => true, 'ticket' => $ticket];
        } catch (TicketNotFoundException $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        } catch (RuntimeException $e) {
            // Erreur metier : par exemple ticket deja ferme
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    // Liste des tickets que l'utilisateur connecté a le droit de voir
    public function listFor(array $user): array
    {
        return $this->ticketService->getTicketsVisibleBy($user['id'], $user['role']);
    }

    // Détail d'un ticket, seulement si l'utilisateur connecté a le droit de le voir
    public function showFor(int $id, array $user): array
    {
        try {
            $ticket = $this->ticketService->getTicket($id);
        } catch (TicketNotFoundException $e) {
            return ['success' => false, 'code' => 404, 'error' => 'Ticket introuvable.'];
        }

        if (!$this->ticketService->canAccess($ticket, $user['id'], $user['role'])) {
            return ['success' => false, 'code' => 403, 'error' => "Vous n'avez pas accès à ce ticket."];
        }

        return ['success' => true, 'ticket' => $ticket];
    }

    // Changement de statut demandé depuis le formulaire d'un ticket
    public function changeStatusFor(int $id, string $status, array $user): array
    {
        if (!$this->ticketService->canChangeStatus($user['role'])) {
            return ['success' => false, 'error' => 'Seul un technicien ou un administrateur peut changer le statut.'];
        }

        $newStatus = TicketStatus::tryFrom($status);

        if ($newStatus === null) {
            return ['success' => false, 'error' => 'Statut invalide.'];
        }

        try {
            $ticket = $this->ticketService->changeStatus($id, $newStatus);

            return ['success' => true, 'ticket' => $ticket];
        } catch (InvalidArgumentException $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        } catch (RuntimeException $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
}
