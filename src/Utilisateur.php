<?php

class Utilisateur
{
    private int $id;
    private string $firstName;
    private string $lastName;
    private string $email;

    public function __construct(
        int $id,
        string $firstName,
        string $lastName,
        string $email
    ) {
        $this->id = $id;
        $this->firstName = $firstName;
        $this->lastName = $lastName;
        $this->changeEmail($email);
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getFullName(): string
    {
        return $this->firstName . " " . $this->lastName;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function changeEmail(string $newEmail): void
    {
        if (!filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Adresse e-mail invalide.');
        }

        $this->email = $newEmail;
    }
}
