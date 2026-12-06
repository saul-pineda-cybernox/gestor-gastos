<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center font-mono">
            <h2 class="font-bold text-lg text-[#00ff41] uppercase tracking-wider">
                >_ {{ __('Detalle del Gasto') }} #{{ $gasto->id }}
            </h2>
            <a href="{{ route('gastos.index') }}"
               class="px-3 py-1.5 bg-black border border-green-500/40 text-green-400 rounded text-xs uppercase tracking-widest hover:bg-green-500/10 transition">
                <- Volver
            </a>
        </div>
    </x-slot>

    <div class="py-8 font-mono">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="terminal-window rounded-lg overflow-hidden">
                <div class="flex items-center justify-between px-4 py-2.5 bg-black/85 border-b border-green-500/30">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-rose-500/80"></span>
                        <span class="w-3 h-3 rounded-full bg-amber-400/80"></span>
                        <span class="w-3 h-3 rounded-full bg-[#00ff41]/80"></span>
                    </div>
                    <span class="text-xs text-green-400/80">root@finsec-ops:~/gastos$ cat record_{{ $gasto->id }}.log</span>
                    <span class="text-[10px] text-green-500/50">READ</span>
                </div>

                <div class="p-6 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 border-b border-green-500/20 pb-4">
                        <div>
                            <p class="text-xs text-green-500/70 uppercase">> Fecha</p>
                            <p class="text-base text-green-200 mt-1">{{ $gasto->fecha->format('d/m/Y') }}</p>
                        </div>

                        <div>
                            <p class="text-xs text-green-500/70 uppercase">> Monto</p>
                            <p class="text-xl font-bold text-[#00ff41] mt-1">${{ number_format($gasto->monto, 2) }}</p>
                        </div>

                        <div>
                            <p class="text-xs text-green-500/70 uppercase">> Forma de pago</p>
                            <p class="text-base text-green-200 mt-1 capitalize">{{ $gasto->forma_pago }}</p>
                        </div>

                        <div>
                            <p class="text-xs text-green-500/70 uppercase">> Categorías</p>
                            <div class="flex flex-wrap gap-1.5 mt-1">
                                @foreach ($gasto->categorias as $categoria)
                                    <span class="px-2 py-0.5 text-xs bg-green-500/10 text-green-300 border border-green-500/40 rounded">
                                        #{{ $categoria->nombre }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div>
                        <p class="text-xs text-green-500/70 uppercase">> Descripción</p>
                        <p class="text-base text-[#00ff41] mt-1">{{ $gasto->descripcion }}</p>
                    </div>

                    <!-- Comprobante -->
                    <div class="border-t border-green-500/20 pt-4">
                        <p class="text-xs text-green-500/70 uppercase mb-2">> Comprobante adjunto</p>
                        @if ($gasto->imagen)
                            <div class="space-y-3">
                                <img src="{{ asset('storage/' . $gasto->imagen) }}"
                                     alt="Comprobante del gasto"
                                     class="max-h-96 rounded border border-green-500/40 object-contain bg-black">
                                <div>
                                    <a href="{{ asset('storage/' . $gasto->imagen) }}" download
                                       class="inline-flex items-center px-3 py-1.5 bg-green-500/10 border border-green-500/50 text-[#00ff41] rounded text-xs font-bold hover:bg-[#00ff41] hover:text-black transition">
                                        [./download_file]
                                    </a>
                                </div>
                            </div>
                        @else
                            <p class="text-xs text-green-500/50 italic">> Sin archivo adjunto.</p>
                        @endif
                    </div>

                    <!-- Acciones -->
                    <div class="border-t border-green-500/20 pt-4 flex items-center justify-end space-x-3">
                        <a href="{{ route('gastos.edit', $gasto) }}"
                           class="px-4 py-2 bg-amber-500/15 border border-amber-400 text-amber-300 rounded text-xs font-bold uppercase tracking-widest hover:bg-amber-400 hover:text-black transition">
                            [Editar]
                        </a>
                        <form action="{{ route('gastos.destroy', $gasto) }}" method="POST"
                              onsubmit="return confirm('¿Seguro que deseas eliminar este gasto?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="px-4 py-2 bg-rose-500/15 border border-rose-500 text-rose-400 rounded text-xs font-bold uppercase tracking-widest hover:bg-rose-500 hover:text-black transition">
                                [Eliminar]
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>