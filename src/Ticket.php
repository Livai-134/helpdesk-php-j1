<?php

class Ticket
{
    private int $id;
    private string $title;
    private string $description;
    private string $priority;
    private string $status;
    private ?Utilisateur $creator;

    public function __construct(
        int $id,
        string $title,
        string $description,
        string $priority,
        string $status,
        ?Utilisateur $creator = null
    ) {
        $allowedStatus = ['ouvert', 'en_cours', 'ferme'];

        if (!in_array($status, $allowedStatus, true)) {
            throw new InvalidArgumentException('Etat invalide.');
        }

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

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getCreator(): ?Utilisateur
    {
        return $this->creator;
    }

    public function display(): void
    {
        echo "Ticket n°" . $this->id . PHP_EOL;
        echo "Titre : " . $this->title . PHP_EOL;
        echo "Description : " . $this->description . PHP_EOL;
        echo "Priorité : " . $this->priority . PHP_EOL;
        echo "État : " . $this->status . PHP_EOL;

        if ($this->creator !== null) {
            echo "Créé par : " . $this->creator->getFullName() . PHP_EOL;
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

    public function close(): void
    {
        $this->status = "ferme";
    }
}
