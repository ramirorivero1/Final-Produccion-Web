<?php

namespace App\Exceptions;

use Exception;

class ValidationException extends Exception
{
    public function __construct($message = "Datos inválidos")
    {
        parent::__construct($message);
    }
}
