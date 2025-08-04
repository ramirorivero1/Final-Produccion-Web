<?php

namespace App\Exceptions;

class ForbiddenException extends ApiException
{
    public function __construct(string $message = "Acceso denegado.")
    {
        parent::__construct($message, 403);
    }
}
