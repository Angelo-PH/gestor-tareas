<?php

namespace App\Http\Controllers;

use App\Models\Tarea;
use Illuminate\Http\Request;

class TareaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tareas = auth()->user()->tareas()->orderBy('created_at', 'desc')->get();
        return view('tareas.index', compact('tareas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tareas.create');
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'titulo' => 'required|max:100',
            'descripcion' => 'nullable|string',
        ]);

        $data['user_id'] = auth()->id();
        $data['estado'] = 'pendiente';

        Tarea::create($data);

        return redirect()->route('tareas.index')->with('success', 'Tarea creada.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Tarea $tarea)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tarea $tarea)
    {
        if ($tarea->user_id !== auth()->id()) abort(403);
        return view('tareas.edit', compact('tarea'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tarea $tarea)
    {
        if ($tarea->user_id !== auth()->id()) abort(403);

        $data = $request->validate([
            'titulo' => 'required|max:100',
            'descripcion' => 'nullable|string',
            'estado' => 'required|in:pendiente,completada',
        ]);

        $tarea->update($data);

        return redirect()->route('tareas.index')->with('success', 'Tarea actualizada.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tarea $tarea)
    {
        if ($tarea->user_id !== auth()->id()) abort(403);
        $tarea->delete();
        return redirect()->route('tareas.index')->with('success', 'Tarea eliminada.');
    }
}
