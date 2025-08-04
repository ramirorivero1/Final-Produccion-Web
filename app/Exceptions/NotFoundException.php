<?php

namespace App\Exceptions;

class NotFoundException extends ApiException
{
    public function __construct(string $resource = "Recurso")
    {
        $message = "{$resource} no encontrado.";
        parent::__construct($message, 404);  // HTTP 404 Not Found
    }
}
