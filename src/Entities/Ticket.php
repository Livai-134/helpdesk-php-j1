<?php

namespace App\Entities;

use App\Interfaces\NotifiableInterface;
use InvalidArgumentException;
use LogicException;

class Ticket implements NotifiableInterface
{
    private int $id;
    private string $title;
    private string $description;
    private string $priority;
    private TicketStatus $status;
    private User $creator;
    private ?Technician $assignedTechnician = null;
    private array $comments = [];

    public function __construct(
        int $id,
        string $title,
        string $description,
        string $priority,
        TicketStatus $status,
        User $creator
    ) {
        $this->id = $id;
        $this->description = $description;
        $this->status = $status;
        $this->creator = $creator;
        $this->changeTitle($title);
        $this->changePriority($priority);
    }

    public function getId(): int
    {
        return $this->id;
    }

    // Utilisée par le repository quand MySQL a généré l'identifiant du ticket
    public function assignId(int $id): void
    {
        if ($this->id !== 0) {
            throw new LogicException('Ce ticket a deja un identifiant.');
        }

        $this->id = $id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getPriority(): string
    {
        return $this->priority;
    }

    public function getStatus(): TicketStatus
    {
        return $this->status;
    }

    public function getCreator(): User
    {
        return $this->creator;
    }

    public function display(): void
    {
        echo "Ticket n°" . $this->id . PHP_EOL;
        echo "Titre : " . $this->title . PHP_EOL;
        echo "Description : " . $this->description . PHP_EOL;
        echo "Priorité : " . $this->priority . PHP_EOL;
        echo "État : " . $this->status->value . PHP_EOL;

        echo "Créé par : " . $this->creator->getDisplayName() . PHP_EOL;

        if ($this->assignedTechnician !== null) {
            echo "Technicien : " . $this->assignedTechnician->getDisplayName() . PHP_EOL;
        } else {
            echo "Technicien : aucun pour le moment" . PHP_EOL;
        }

        echo "Commentaires : " . count($this->comments) . PHP_EOL;

        foreach ($this->comments as $comment) {
            echo "  - " . $comment->getAuthor()->getName() . " : " . $comment->getContent() . PHP_EOL;
        }

        echo "--------------------" . PHP_EOL;
    }

    public function changeTitle(string $newTitle): void
    {
        if (trim($newTitle) === '') {
            throw new InvalidArgumentException('Le titre ne peut pas etre vide.');
        }

        $this->title = $newTitle;
    }

    public function changePriority(string $newPriority): void
    {
        $allowedPriorities = ['basse', 'normale', 'haute', 'critique'];

        if (!in_array($newPriority, $allowedPriorities, true)) {
            throw new InvalidArgumentException('Priorite invalide.');
        }

        $this->priority = $newPriority;
    }

    public function startProgress(): void
    {
        $this->status = TicketStatus::IN_PROGRESS;
    }

    public function close(): void
    {
        $this->status = TicketStatus::CLOSED;
    }

    public function assignTo(Technician $technician): void
    {
        $this->assignedTechnician = $technician;
    }

    public function getAssignedTechnician(): ?Technician
    {
        return $this->assignedTechnician;
    }

    public function unassign(): void
    {
        $this->assignedTechnician = null;
    }

    public function addComment(Comment $comment): void
    {
        $this->comments[] = $comment;
    }

    public function getComments(): array
    {
        return $this->comments;
    }

    public function getNotificationMessage(): string
    {
        $statusLabels = [
            'ouvert' => 'ouvert',
            'en_cours' => 'en cours de traitement',
            'ferme' => 'fermé',
        ];

        return 'Le ticket #' . $this->id . ' "' . $this->title . '" est actuellement '
            . $statusLabels[$this->status->value] . '.';
    }
}
