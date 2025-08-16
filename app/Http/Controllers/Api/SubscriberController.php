<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class SubscriberController extends Controller
{
    // GET /subscribers → lista usuarios
    public function index()
    {
        return response()->json(User::all(), 200);
    }

    // POST /subscribers → guarda usuario
    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
        ]);

        $user = User::create($request->only('name', 'email'));

        // Dispara un evento para enviar correo de bienvenida
        \App\Jobs\SendWelcomeEmail::dispatch($user);

        return response()->json($user, 201);
    }

    public function destroy($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }

        $user->delete();

        return response()->json(['message' => 'Usuario eliminado correctamente'], 200);
    }
}
