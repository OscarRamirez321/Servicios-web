<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Esta línea le pide al Modelo User que traiga todos los registros y los devuelva.
        return User::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Aquí iría el código para CREAR un nuevo usuario.
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        // Aquí iría el código para MOSTRAR un solo usuario.
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        // Aquí iría el código para ACTUALIZAR un usuario existente.
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        // Aquí iría el código para ELIMINAR un usuario.
    }
}