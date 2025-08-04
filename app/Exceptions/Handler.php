<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;

use Illuminate\Validation\ValidationException as LaravelValidationException;
use Illuminate\Database\QueryException;

// Excepciones personalizadas
use App\Exceptions\ApiException;
use App\Exceptions\BadRequestException;
use App\Exceptions\ConflictException;
use App\Exceptions\DuplicateEntryException;
use App\Exceptions\ForbiddenException;
use App\Exceptions\InvalidRoleException;
use App\Exceptions\NotFoundException;
use App\Exceptions\TooManyRequestsException;
use App\Exceptions\UnauthorizedException;
use App\Exceptions\ValidationException;

class Handler extends ExceptionHandler
{
    protected $dontReport = [];

    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    public function register(): void
    {
        $this->renderable(function (Throwable $e, $request) {
            if (!$request->expectsJson()) return;

            return match (true) {
                $e instanceof ApiException => $this->jsonError($e->getMessage(), $this->httpCode($e->getCode(), 400)),
                $e instanceof BadRequestException => $this->jsonError($e->getMessage(), 400),
                $e instanceof ValidationException => $this->jsonError($e->getMessage(), 422),
                $e instanceof DuplicateEntryException => $this->jsonError($e->getMessage(), 409),
                $e instanceof ConflictException => $this->jsonError($e->getMessage(), 409),
                $e instanceof ForbiddenException => $this->jsonError($e->getMessage(), 403),
                $e instanceof InvalidRoleException => $this->jsonError($e->getMessage(), 422),
                $e instanceof NotFoundException => $this->jsonError($e->getMessage(), 404),
                $e instanceof TooManyRequestsException => $this->jsonError($e->getMessage(), 429),
                $e instanceof UnauthorizedException => $this->jsonError($e->getMessage(), 401),

                // Laravel ValidationException (con errores múltiples)
                $e instanceof LaravelValidationException =>
                    response()->json([
                        'error' => 'Datos inválidos',
                        'details' => $e->errors()
                    ], 422),

                // Errores de base de datos
                $e instanceof QueryException =>
                    $this->jsonError(
                        'Error de base de datos',
                        500,
                        config('app.debug') ? $e->getMessage() : null
                    ),

                // Otros errores no controlados
                default =>
                    $this->jsonError(
                        'Error interno en el servidor',
                        500,
                        config('app.debug') ? $e->getMessage() : null
                    ),
            };
        });
    }

    /**
     * Helper para construir respuestas JSON de error
     */
    private function jsonError(string $message, int $status = 500, string|null $debug = null)
    {
        $response = ['error' => $message];

        if ($debug) {
            $response['debug'] = $debug;
        }

        return response()->json($response, $status);
    }

    /**
     * Valida y devuelve un código HTTP aceptable
     */
    private function httpCode(int $code, int $default = 400): int
    {
        return ($code >= 100 && $code <= 599) ? $code : $default;
    }
}
