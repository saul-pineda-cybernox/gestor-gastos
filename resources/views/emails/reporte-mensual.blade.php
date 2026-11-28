<x-mail::message>
# Reporte de Gastos - {{ $mesAnio }}

Hola **{{ $user->name }}**, aquí tienes el resumen de tus gastos registrados este mes:

@if ($gastos->isEmpty())
No registraste gastos durante **{{ $mesAnio }}**.
@else
<x-mail::table>
| Fecha | Descripción | Forma de pago | Monto |
| :--- | :--- | :--- | ---: |
@foreach ($gastos as $gasto)
| {{ $gasto->fecha->format('d/m/Y') }} | {{ $gasto->descripcion }} | {{ ucfirst($gasto->forma_pago) }} | ${{ number_format($gasto->monto, 2) }} |
@endforeach
</x-mail::table>

**Total gastado en el mes:** ${{ number_format($total, 2) }}
@endif

<x-mail::button :url="route('gastos.index')">
Ver mis gastos
</x-mail::button>

Saludos,<br>
{{ config('app.name') }}
</x-mail::message>