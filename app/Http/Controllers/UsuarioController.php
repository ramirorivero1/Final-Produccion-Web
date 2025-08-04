<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use App\Exceptions\ValidationException;
use App\Exceptions\ConflictException;
use App\Exceptions\NotFoundException;
use App\Exceptions\InternalServerErrorException;
use App\Exceptions\UnauthorizedException;

class UsuarioController extends Controller
{
    // Subir foto
    public function subirFoto(Request $request, $id)
    {
        $usuario = Usuario::find($id);

        if (!$usuario) {
            throw new NotFoundException('Usuario');
        }

        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('fotos', 'public');
            $usuario->foto = $path;
            $usuario->save();

            return response()->json(['message' => 'Foto actualizada', 'path' => $path]);
        }

        throw new ValidationException('No se envió ninguna foto.');
    }

    // Crear usuario
    public function crearUsuario(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'dni' => 'required|unique:Usuario,dni',
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'telefono' => 'required|unique:Usuario,telefono',
            'email' => 'required|email|unique:Usuario,email',
            'contraseña' => 'required|min:6',
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator->errors()->first());
        }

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
                'contraseña' => Hash::make($request->contraseña),
                'fecha_creacion' => now(),
                'estado' => 1,
                'foto' => $request->foto ?? null,
            ]);

            return response()->json(['message' => 'Usuario creado', 'usuario' => $usuario], 201);
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() == 23000) {
                throw new ConflictException('DNI, teléfono o email ya registrado.');
            }
            \Log::error('Error DB al crear usuario: ' . $e->getMessage());
            throw new InternalServerErrorException();
        } catch (\Exception $e) {
            \Log::error('Error general al crear usuario: ' . $e->getMessage());
            throw new InternalServerErrorException();
        }
    }

    // ✅ Login usuario (nuevo método)
    public function login(Request $request)
{
    $validator = Validator::make($request->all(), [
        'email' => 'nullable|email',
        'dni' => 'nullable|string',
        'contraseña' => 'required'
    ]);

    if ($validator->fails()) {
        throw new ValidationException($validator->errors()->first());
    }

    $passwordInput = $request->input('contraseña');

    $query = Usuario::query();

    if ($request->filled('email')) {
        $query->where('email', $request->input('email'));
    } elseif ($request->filled('dni')) {
        $query->where('dni', $request->input('dni'));
    } else {
        throw new ValidationException('Debe enviar email o dni.');
    }

    $usuario = $query->first();

    if (!$usuario || !Hash::check($passwordInput, $usuario->contraseña)) {
        throw new UnauthorizedException('Credenciales incorrectas.');
    }

    return response()->json([
        'message' => 'Login exitoso',
        'usuario' => [
            'id' => $usuario->id,
            'nombre' => $usuario->nombre,
            'apellido' => $usuario->apellido,
            'email' => $usuario->email,
            'rol' => $usuario->rol
        ]
    ], 200);
}

}
