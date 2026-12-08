<?php

class Client extends User
{
    public function getRole(): string
    {
        return 'Client';
    }
}
