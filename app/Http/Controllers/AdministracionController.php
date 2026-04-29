<?php

namespace App\Http\Controllers;
use Illuminate\Http\RedirectResponse;
use App\Models\Administracion;
use Illuminate\Http\Request;
use App\Http\Requests\StoreAdministracionReques;

class AdministracionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = Administracion::latest()->paginate(10);
        return view('administracion.index', compact('items'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('administracion.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAdministracionReques $request)
    {
        Administracion::create($request->validated());
        return redirect()->route('administracion.index')->with('success', 'Item creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Administracion $administracion)
    {
        return view('administracion.show', compact('administracion'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Administracion $administracion)
    {
        return view('administracion.edit', compact('administracion'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreAdministracionReques $request, Administracion $administracion)
    {
        $administracion->update($request->validated());

        return redirect()->route('administracion.index')
            ->with('success', 'Inventario actualizado.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Administracion $administracion)
    {
        $administracion->delete();

        return redirect()->route('administracion.index')
            ->with('success', 'Item eliminado exitosamente.');
    }
}
