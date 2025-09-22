<?php

namespace App\Http\Controllers;

use App\Models\Prestamo;
use Illuminate\Http\Request;

class PrestamoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Le pedimos al Modelo Prestamo que nos devuelva todos los registros.
        return Prestamo::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Aquí iría el código para CREAR un nuevo préstamo.
    }

    /**
     * Display the specified resource.
     */
    public function show(Prestamo $prestamo)
    {
        // Aquí iría el código para MOSTRAR un solo préstamo.
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Prestamo $prestamo)
    {
        // Aquí iría el código para ACTUALIZAR un préstamo existente.
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Prestamo $prestamo)
    {
        // Aquí iría el código para ELIMINAR un préstamo.
    }
}