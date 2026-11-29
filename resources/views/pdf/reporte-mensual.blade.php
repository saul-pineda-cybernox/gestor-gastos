<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte Mensual de Gastos - {{ $mesAnio }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1f2937; }
        h1 { font-size: 18px; color: #312e81; margin-bottom: 4px; }
        .meta { color: #6b7280; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #d1d5db; padding: 8px; text-align: left; }
        th { background-color: #eef2ff; color: #312e81; }
        .monto { text-align: right; }
        .total { margin-top: 16px; text-align: right; font-size: 14px; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Reporte Mensual de Gastos - {{ $mesAnio }}</h1>
    <p class="meta">Usuario: {{ $user->name }} ({{ $user->email }})</p>

    @if ($gastos->isEmpty())
        <p>No se registraron gastos durante {{ $mesAnio }}.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Descripción</th>
                    <th>Categorías</th>
                    <th>Forma de pago</th>
                    <th class="monto">Monto</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($gastos as $gasto)
                    <tr>
                        <td>{{ $gasto->fecha->format('d/m/Y') }}</td>
                        <td>{{ $gasto->descripcion }}</td>
                        <td>{{ $gasto->categorias->pluck('nombre')->join(', ') }}</td>
                        <td>{{ ucfirst($gasto->forma_pago) }}</td>
                        <td class="monto">${{ number_format($gasto->monto, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <p class="total">Total del mes: ${{ number_format($total, 2) }}</p>
    @endif
</body>
</html>