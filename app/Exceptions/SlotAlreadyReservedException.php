<?php

namespace App\Exceptions;

use Exception;
use Throwable;

class SlotAlreadyReservedException extends Exception
{
    public function __construct(?Throwable $previous = null)
    {
        parent::__construct(
            'Ese recurso y franja ya tienen una reserva activa. Elige otro horario.',
            previous: $previous,
        );
    }
}
