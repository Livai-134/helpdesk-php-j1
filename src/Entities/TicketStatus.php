<?php

namespace App\Entities;

enum TicketStatus: string
{
    case OPEN = 'ouvert';
    case IN_PROGRESS = 'en_cours';
    case CLOSED = 'ferme';
}
