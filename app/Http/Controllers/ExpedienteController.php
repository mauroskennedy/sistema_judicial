<?php

namespace App\Http\Controllers;

use App\Models\Expediente;
use App\Models\User;
use App\Models\Tipo;
use App\Models\Estado;
use Illuminate\Http\Request;

class ExpedienteController extends Controller
{
    public function __construct()
    {
        // Protege todas las rutas con auth
        $this->middleware('auth');
    }

    /**
     * Mostrar listado de expedientes
     */
    public function index()
    {
        $expedientes = Expediente::with(['user', 'tipo', 'estado'])->get();
        return view('expedientes.index', compact('expedientes'));
    }

    /**
     * Formulario para crear nuevo expediente
     */
    public function create()
    {
        $users = User::orderBy('apellido_pat')->get();
        $tipos = Tipo::orderBy('nombre_tipo')->get();
        $estados = Estado::orderBy('nombre_estados')->get();

        return view('expedientes.create', compact('users', 'tipos', 'estados'));
    }

    /**
     * Guardar nuevo expediente
     */
    public function store(Request $request)
    {
        $request->validate([
            'numero_libro' => 'required|unique:expedientes,numero_libro',
            'user_id'      => 'required|exists:users,id',
            'tipo_id'      => 'required|exists:tipos,id',
            'estado_id'    => 'required|exists:estados,id',
            'fecha'        => 'nullable|date',
        ]);

        Expediente::create([
            'numero_libro' => $request->numero_libro,
            'user_id'      => $request->user_id,
            'tipo_id'      => $request->tipo_id,
            'estado_id'    => $request->estado_id,
            'fecha'        => $request->fecha,
        ]);

        return redirect()->route('expedientes.index')
            ->with('success', 'Expediente creado correctamente.');
    }

    /**
     * Formulario para editar expediente
     */
    public function edit(Expediente $expediente)
    {
        $users = User::orderBy('apellido_pat')->get();
        $tipos = Tipo::orderBy('nombre_tipo')->get();
        $estados = Estado::orderBy('nombre_estados')->get();

        return view('expedientes.edit', compact('expediente', 'users', 'tipos', 'estados'));
    }

    /**
     * Actualizar expediente
     */
    public function update(Request $request, Expediente $expediente)
    {
        $request->validate([
            'numero_libro' => 'required|unique:expedientes,numero_libro,' . $expediente->id,
            'user_id'      => 'required|exists:users,id',
            'tipo_id'      => 'required|exists:tipos,id',
            'estado_id'    => 'required|exists:estados,id',
            'fecha'        => 'nullable|date',
        ]);

        $expediente->update([
            'numero_libro' => $request->numero_libro,
            'user_id'      => $request->user_id,
            'tipo_id'      => $request->tipo_id,
            'estado_id'    => $request->estado_id,
            'fecha'        => $request->fecha,
        ]);

        return redirect()->route('expedientes.index')
            ->with('success', 'Expediente actualizado correctamente.');
    }

    /**
     * Eliminar expediente
     */
    public function destroy(Expediente $expediente)
    {
        $expediente->delete();
        return redirect()->route('expedientes.index')
            ->with('success', 'Expediente eliminado correctamente.');
    }
}
