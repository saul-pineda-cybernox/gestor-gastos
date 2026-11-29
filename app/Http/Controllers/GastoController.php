<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Mail\ReporteMensualGastos;
use Illuminate\Support\Facades\Mail;
use App\Models\Categoria;
use App\Models\Gasto;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class GastoController extends Controller
{
    public function index()
    {
        /** @var User $user */
        $user = auth()->user();

        // Eager Loading ('categorias') para evitar el problema N+1
        $gastos = $user->gastos()
            ->with('categorias')
            ->orderBy('fecha', 'desc')
            ->paginate(10);

        return view('gastos.index', compact('gastos'));
    }

    public function create()
    {
        $categorias = Categoria::orderBy('nombre')->get();

        return view('gastos.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'fecha' => ['required', 'date'],
            'descripcion' => ['required', 'string', 'max:255'],
            'forma_pago' => ['required', 'in:efectivo,credito,debito'],
            'monto' => ['required', 'numeric', 'gt:0', 'decimal:0,2'],
            'categorias' => ['required', 'array', 'min:1'],
            'categorias.*' => ['exists:categorias,id'],
            'imagen' => ['nullable', 'image', 'max:10240'], // Máximo 10 MB (10240 KB)
        ]);

        $rutaImagen = null;
        if ($request->hasFile('imagen')) {
            $rutaImagen = $request->file('imagen')->store('gastos', 'public');
        }

        /** @var User $user */
        $user = auth()->user();

        $gasto = $user->gastos()->create([
            'fecha' => $validated['fecha'],
            'descripcion' => $validated['descripcion'],
            'forma_pago' => $validated['forma_pago'],
            'monto' => $validated['monto'],
            'imagen' => $rutaImagen,
        ]);

        $gasto->categorias()->sync($validated['categorias']);

        return redirect()->route('gastos.index')
            ->with('success', 'Gasto registrado correctamente.');
    }

    public function show(Gasto $gasto)
    {
        Gate::authorize('view', $gasto);
        $gasto->load('categorias');

        return view('gastos.show', compact('gasto'));
    }

    public function edit(Gasto $gasto)
    {
        Gate::authorize('update', $gasto);
        $gasto->load('categorias');
        $categorias = Categoria::orderBy('nombre')->get();

        return view('gastos.edit', compact('gasto', 'categorias'));
    }

    public function update(Request $request, Gasto $gasto)
    {
        Gate::authorize('update', $gasto);

        $validated = $request->validate([
            'fecha' => ['required', 'date'],
            'descripcion' => ['required', 'string', 'max:255'],
            'forma_pago' => ['required', 'in:efectivo,credito,debito'],
            'monto' => ['required', 'numeric', 'gt:0', 'decimal:0,2'],
            'categorias' => ['required', 'array', 'min:1'],
            'categorias.*' => ['exists:categorias,id'],
            'imagen' => ['nullable', 'image', 'max:10240'],
        ]);

        $rutaImagen = $gasto->imagen;

        if ($request->hasFile('imagen')) {
            // Si ya tenía una imagen anterior, la eliminamos para no dejar basura
            if ($gasto->imagen && Storage::disk('public')->exists($gasto->imagen)) {
                Storage::disk('public')->delete($gasto->imagen);
            }
            $rutaImagen = $request->file('imagen')->store('gastos', 'public');
        }

        $gasto->update([
            'fecha' => $validated['fecha'],
            'descripcion' => $validated['descripcion'],
            'forma_pago' => $validated['forma_pago'],
            'monto' => $validated['monto'],
            'imagen' => $rutaImagen,
        ]);

        $gasto->categorias()->sync($validated['categorias']);

        return redirect()->route('gastos.index')
            ->with('success', 'Gasto actualizado correctamente.');
    }

    public function destroy(Gasto $gasto)
    {
        Gate::authorize('delete', $gasto);

        // Eliminar imagen asociada si existe
        if ($gasto->imagen && Storage::disk('public')->exists($gasto->imagen)) {
            Storage::disk('public')->delete($gasto->imagen);
        }

        // Ejecuta Soft Delete en la base de datos
        $gasto->delete();

        return redirect()->route('gastos.index')
            ->with('success', 'Gasto eliminado correctamente.');
    }

    public function enviarReporteMensual()
    {
        /** @var User $user */
        $user = auth()->user();

        $ahora = now();

        $gastos = $user->gastos()
            ->with('categorias')
            ->whereYear('fecha', $ahora->year)
            ->whereMonth('fecha', $ahora->month)
            ->orderBy('fecha', 'asc')
            ->get();

        $total = (float) $gastos->sum('monto');
        $mesAnio = ucfirst($ahora->locale('es')->translatedFormat('F Y'));

        Mail::to($user->email)->send(
            new ReporteMensualGastos($user, $gastos, $total, $mesAnio)
        );

        return redirect()->route('gastos.index')
            ->with('success', "Reporte mensual de {$mesAnio} enviado a {$user->email}.");
    }

     public function descargarPdfMensual()
    {
       /** @var User $user */
       $user = auth()->user();
       $ahora = now();

       $gastos = $user->gastos()
          ->with('categorias')
          ->whereYear('fecha', $ahora->year)
          ->whereMonth('fecha', $ahora->month)
          ->orderBy('fecha', 'asc')
          ->get();

       $total = (float) $gastos->sum('monto');
       $mesAnio = ucfirst($ahora->locale('es')->translatedFormat('F Y'));

       $pdf = Pdf::loadView('pdf.reporte-mensual', compact('user', 'gastos', 'total', 'mesAnio'));

       return $pdf->download("reporte-gastos-{$mesAnio}.pdf");
    }
}