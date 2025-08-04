<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;

class ApiException extends Exception
{
    protected int $status;

    public function __construct(string $message = "Error inesperado", int $status = 500)
    {
        parent::__construct($message);
        $this->status = $status;
    }

    public function render(): JsonResponse
    {
        return response()->json([
            'error' => true,
            'message' => $this->getMessage()
        ], $this->status);
    }
}
