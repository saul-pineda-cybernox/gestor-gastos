<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between items-center gap-3 font-mono">
            <h2 class="font-bold text-lg text-[#00ff41] tracking-wider uppercase drop-shadow-[0_0_8px_rgba(0,255,65,0.4)]">
                >_ {{ __('Mis Gastos') }}
            </h2>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('gastos.descargar-pdf') }}"
                   class="inline-flex items-center px-3 py-2 bg-black/60 border border-green-500/50 rounded text-xs text-green-300 uppercase tracking-widest hover:bg-green-500/20 hover:border-[#00ff41] transition">
                    [./export_pdf]
                </a>

                <form action="{{ route('gastos.enviar-reporte') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="inline-flex items-center px-3 py-2 bg-black/60 border border-emerald-400/60 rounded text-xs text-emerald-300 uppercase tracking-widest hover:bg-emerald-500/20 hover:border-emerald-300 transition">
                        [./send_mail]
                    </button>
                </form>

                <a href="{{ route('gastos.create') }}"
                   class="inline-flex items-center px-4 py-2 bg-[#00ff41]/15 border border-[#00ff41] rounded font-bold text-xs text-[#00ff41] uppercase tracking-widest hover:bg-[#00ff41] hover:text-black transition shadow-[0_0_12px_rgba(0,255,65,0.25)]">
                    + Nuevo Gasto
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8 font-mono">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 bg-black/90 border border-[#00ff41] text-[#00ff41] rounded text-sm shadow-[0_0_15px_rgba(0,255,65,0.15)]">
                    <span class="font-bold">[OK]</span> {{ session('success') }}
                </div>
            @endif

            <!-- Ventana de Terminal -->
            <div class="terminal-window rounded-lg overflow-hidden">
                <!-- Barra superior -->
                <div class="flex items-center justify-between px-4 py-2.5 bg-black/85 border-b border-green-500/30">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-rose-500/80"></span>
                        <span class="w-3 h-3 rounded-full bg-amber-400/80"></span>
                        <span class="w-3 h-3 rounded-full bg-[#00ff41]/80"></span>
                    </div>
                    <span class="text-xs text-green-400/80 tracking-wider">
                        root@finsec-ops:~/gastos$ ls -la
                    </span>
                    <span class="text-[10px] text-green-500/50">DB::ONLINE</span>
                </div>

                <div class="p-6 overflow-x-auto">
                    <table class="min-w-full divide-y divide-green-500/20">
                        <thead>
                            <tr class="text-left text-xs text-green-400/70 uppercase tracking-wider border-b border-green-500/30">
                                <th class="px-4 py-3">Fecha</th>
                                <th class="px-4 py-3">Descripción</th>
                                <th class="px-4 py-3">Monto</th>
                                <th class="px-4 py-3">Categorías</th>
                                <th class="px-4 py-3 text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-green-500/15 text-sm">
                            @forelse ($gastos as $gasto)
                                <tr class="hover:bg-[#00ff41]/5 transition">
                                    <td class="px-4 py-4 whitespace-nowrap text-green-400/80">
                                        {{ $gasto->fecha->format('d/m/Y') }}
                                    </td>
                                    <td class="px-4 py-4 text-[#00ff41] font-medium">
                                        {{ $gasto->descripcion }}
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap font-bold text-[#00ff41]">
                                        ${{ number_format($gasto->monto, 2) }}
                                    </td>
                                    <td class="px-4 py-4">
                                        <div class="flex flex-wrap gap-1.5">
                                            @foreach ($gasto->categorias as $categoria)
                                                <span class="px-2 py-0.5 text-xs bg-green-500/10 text-green-300 border border-green-500/40 rounded">
                                                    #{{ $categoria->nombre }}
                                                </span>
                                            @endforeach
                                        </div>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap text-right text-xs space-x-3">
                                        <a href="{{ route('gastos.show', $gasto) }}" class="text-cyan-400 hover:text-cyan-300 hover:underline">[ver]</a>
                                        <a href="{{ route('gastos.edit', $gasto) }}" class="text-amber-400 hover:text-amber-300 hover:underline">[editar]</a>
                                        <form action="{{ route('gastos.destroy', $gasto) }}" method="POST" class="inline"
                                              onsubmit="return confirm('¿Seguro que deseas eliminar este gasto?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-rose-400 hover:text-rose-300 hover:underline">[eliminar]</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-8 text-center text-green-500/60">
                                        > 0 registros encontrados en la base de datos.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-5">
                        {{ $gastos->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>