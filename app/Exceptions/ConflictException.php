<?php

namespace App\Exceptions;

use Exception;

class ConflictException extends Exception
{
    public function __construct($message = "Conflicto de datos")
    {
        parent::__construct($message);
    }
}
