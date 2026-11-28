<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Detalle del Gasto') }}
            </h2>
            <a href="{{ route('gastos.index') }}"
               class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md text-xs font-semibold uppercase tracking-widest hover:bg-gray-300">
                ← Volver al listado
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 space-y-6">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 border-b pb-4">
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase">Fecha</p>
                        <p class="text-base text-gray-900 mt-1">{{ $gasto->fecha->format('d/m/Y') }}</p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase">Monto</p>
                        <p class="text-xl font-bold text-indigo-600 mt-1">${{ number_format($gasto->monto, 2) }}</p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase">Forma de pago</p>
                        <p class="text-base text-gray-900 mt-1 capitalize">{{ $gasto->forma_pago }}</p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase">Categorías</p>
                        <div class="flex flex-wrap gap-1 mt-1">
                            @foreach ($gasto->categorias as $categoria)
                                <span class="px-2 py-1 text-xs font-medium bg-indigo-100 text-indigo-800 rounded-full">
                                    {{ $categoria->nombre }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase">Descripción</p>
                    <p class="text-base text-gray-900 mt-1">{{ $gasto->descripcion }}</p>
                </div>

                <!-- Comprobante / Imagen -->
                <div class="border-t pt-4">
                    <p class="text-xs font-semibold text-gray-500 uppercase mb-2">Comprobante</p>
                    @if ($gasto->imagen)
                        <div class="space-y-3">
                            <img src="{{ asset('storage/' . $gasto->imagen) }}"
                                 alt="Comprobante del gasto"
                                 class="max-h-96 rounded-lg border shadow-sm object-contain">
                            <div>
                                <a href="{{ asset('storage/' . $gasto->imagen) }}" download
                                   class="inline-flex items-center px-3 py-1.5 bg-indigo-50 text-indigo-700 rounded-md text-xs font-semibold hover:bg-indigo-100">
                                    Descargar imagen
                                </a>
                            </div>
                        </div>
                    @else
                        <p class="text-sm text-gray-500 italic">Este gasto no tiene comprobante adjunto.</p>
                    @endif
                </div>

                <!-- Botones de acción -->
                <div class="border-t pt-4 flex items-center justify-end space-x-3">
                    <a href="{{ route('gastos.edit', $gasto) }}"
                       class="px-4 py-2 bg-amber-500 text-white rounded-md text-xs font-semibold uppercase tracking-widest hover:bg-amber-600">
                        Editar
                    </a>
                    <form action="{{ route('gastos.destroy', $gasto) }}" method="POST"
                          onsubmit="return confirm('¿Seguro que deseas eliminar este gasto?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="px-4 py-2 bg-red-600 text-white rounded-md text-xs font-semibold uppercase tracking-widest hover:bg-red-700">
                            Eliminar
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>