<?php

namespace App\Exceptions;

class TooManyRequestsException extends ApiException
{
    public function __construct(string $message = "Demasiadas solicitudes. Intente más tarde.")
    {
        parent::__construct($message, 429);
    }
}
