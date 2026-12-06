<x-app-layout>
    <x-slot name="header">
        <h2 class="font-mono font-bold text-lg text-[#00ff41] uppercase tracking-wider">
            >_ {{ __('Editar Gasto') }} #{{ $gasto->id }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="terminal-window rounded-lg overflow-hidden">
                <div class="flex items-center justify-between px-4 py-2.5 bg-black/85 border-b border-green-500/30 font-mono">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 rounded-full bg-rose-500/80"></span>
                        <span class="w-3 h-3 rounded-full bg-amber-400/80"></span>
                        <span class="w-3 h-3 rounded-full bg-[#00ff41]/80"></span>
                    </div>
                    <span class="text-xs text-green-400/80">root@finsec-ops:~/gastos$ nano record_{{ $gasto->id }}</span>
                    <span class="text-[10px] text-amber-400/70">EDIT</span>
                </div>
                <div class="p-6">
                    <form id="gasto-form" action="{{ route('gastos.update', $gasto) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        @include('gastos._form')
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>