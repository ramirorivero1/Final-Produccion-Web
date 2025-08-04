<?php

namespace App\Exceptions;

use Exception;

class BadRequestException extends Exception
{
    public function __construct($message = "Solicitud incorrecta")
    {
        parent::__construct($message);
    }
}
