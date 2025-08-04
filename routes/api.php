<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Usuario;
use App\Models\Noticia;
use App\Models\Testimonio;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

// Endpoint para crear usuarios (ya lo tenías)
Route::post('/usuarios', function (Request $request) {
    try {
        $usuario = Usuario::create([
            'dni' => $request->dni,
            'nombre' => $request->nombre,
            'segundo_nombre' => $request->segundo_nombre ?? null,
            'apellido' => $request->apellido,
            'direccion' => $request->direccion,
            'telefono' => $request->telefono,
            'email' => $request->email,
            'rol' => $request->rol ?? 'usuario',
            'contraseña' => bcrypt($request->contraseña),
            'fecha_creacion' => now(),
            'estado' => 1,
            'foto' => !empty($request->foto) ? $request->foto : null,
        ]);

        return response()->json(['message' => 'Usuario creado', 'user' => $usuario], 201);

    } catch (QueryException $e) {
        \Log::error('Error al crear usuario: ' . $e->getMessage());

        if (strpos($e->getMessage(), 'UQ_Usuario_Email') !== false) {
            return response()->json(['error' => 'El correo electrónico ya está en uso.'], 409);
        }

        return response()->json(['error' => 'Error interno al registrar usuario'], 500);
    } catch (\Exception $e) {
        \Log::error('Error inesperado al crear usuario: ' . $e->getMessage());
        return response()->json(['error' => 'Error interno al registrar usuario'], 500);
    }
});

// 📢 NUEVOS ENDPOINTS

// Listado de noticias
Route::get('/noticias', function () {
    return response()->json(Noticia::all());
});

// Listado de testimonios
Route::get('/testimonios', function () {
    return response()->json(Testimonio::all());
});
Route::post('/login', function (Request $request) {
    $validator = Validator::make($request->all(), [
        'email' => 'nullable|email',
        'dni' => 'nullable|string',
        'contraseña' => 'required',
    ]);

    if ($validator->fails()) {
        return response()->json(['error' => $validator->errors()->first()], 422);
    }

    $passwordInput = $request->input('contraseña');

    $query = Usuario::query();

    if ($request->filled('email')) {
        $query->where('email', $request->input('email'));
    } elseif ($request->filled('dni')) {
        $query->where('dni', $request->input('dni'));
    } else {
        return response()->json(['message' => 'Debe enviar email o dni.'], 400);
    }

    $usuario = $query->first();

    if (!$usuario) {
        return response()->json(['message' => 'Usuario no encontrado'], 404);
    }

    if (!Hash::check($passwordInput, $usuario->contraseña)) {
        return response()->json(['message' => 'Contraseña incorrecta'], 401);
    }

    return response()->json([
        'message' => 'Login correcto',
        'usuario' => [
            'id' => $usuario->id,
            'nombre' => $usuario->nombre,
            'apellido' => $usuario->apellido,
            'email' => $usuario->email,
            'rol' => $usuario->rol,
        ]
    ], 200);
});
