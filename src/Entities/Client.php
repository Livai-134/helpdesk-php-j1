<?php

namespace App\Entities;

class Client extends User
{
    public function getRole(): string
    {
        return 'Client';
    }
}
