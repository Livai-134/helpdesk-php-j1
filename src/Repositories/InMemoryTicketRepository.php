<?php

namespace App\Repositories;

use App\Entities\Ticket;

class InMemoryTicketRepository implements TicketRepositoryInterface
{
    // Les tickets sont ranges par leur id : [id => Ticket]
    private array $tickets = [];

    public function save(Ticket $ticket): Ticket
    {
        // Un nouveau ticket (id 0) recoit le prochain id libre, comme le ferait MySQL
        if ($ticket->getId() === 0) {
            $ticket->assignId(count($this->tickets) === 0 ? 1 : max(array_keys($this->tickets)) + 1);
        }

        $this->tickets[$ticket->getId()] = $ticket;

        return $ticket;
    }

    public function findById(int $id): ?Ticket
    {
        return $this->tickets[$id] ?? null;
    }

    public function findAll(): array
    {
        return array_values($this->tickets);
    }

    public function findByUserId(int $userId): array
    {
        $result = [];

        foreach ($this->tickets as $ticket) {
            if ($ticket->getCreator()->getId() === $userId) {
                $result[] = $ticket;
            }
        }

        return $result;
    }

    public function delete(int $id): bool
    {
        if (!isset($this->tickets[$id])) {
            return false;
        }

        unset($this->tickets[$id]);

        return true;
    }
}
