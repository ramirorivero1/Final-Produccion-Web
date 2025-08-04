<?php

namespace App\Exceptions;

use Exception;

class DuplicateEntryException extends Exception
{
    public function __construct($field = "registro duplicado")
    {
        parent::__construct("El valor de {$field} ya está registrado.");
    }
}
