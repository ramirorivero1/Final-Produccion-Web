<?php

namespace App\Exceptions;

use Exception;

class InvalidRoleException extends Exception
{
    public function __construct()
    {
        parent::__construct("El rol especificado no es válido.");
    }
}
