<?php

namespace App\Controllers;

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
}
