<?php

namespace App\Http\Controllers;
use App\Http\Requests\StoreReporteRequest;
use App\Models\reporte;
use Illuminate\Support\Facades\Auth;

class ReporteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $reportes = reporte::with('user')->latest()->paginate(15);
        return view('reportes.index', compact('reportes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('reportes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreReporteRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = Auth::id();

        reporte::create($data);

        return redirect()->route('reportes.index')
            ->with('success', 'Reporte de producción creado correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(reporte $reporte)
    {
        return view('reportes.show', compact('reporte'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(reporte $reporte)
    {
        return view('reportes.edit', compact('reporte'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreReporteRequest $request, reporte $reporte)
    {
        $reporte->update($request->validated());

        return redirect()->route('reportes.index')
            ->with('success', 'Reporte de producción actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(reporte $reporte)
    {
        $reporte->delete();

        return redirect()->route('reportes.index')
            ->with('success', 'Reporte de producción eliminado correctamente.');
    }
}
