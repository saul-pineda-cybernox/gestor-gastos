@if ($errors->any())
    <div class="mb-4 p-4 bg-rose-950/80 border border-rose-500 text-rose-300 rounded font-mono text-sm">
        <p class="font-bold mb-1">[ERROR] Corrige los siguientes campos:</p>
        <ul class="list-disc list-inside text-xs space-y-0.5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 gap-4 font-mono">
    <!-- Fecha -->
    <div>
        <label for="fecha" class="block text-xs font-bold uppercase tracking-wider text-[#00ff41] mb-1">
            <span class="text-green-500/70">></span> Fecha *
        </label>
        <input type="date" name="fecha" id="fecha" required
               value="{{ old('fecha', isset($gasto) ? $gasto->fecha->format('Y-m-d') : date('Y-m-d')) }}"
               class="cyber-input block w-full rounded-md px-3 py-2 text-sm">
        @error('fecha')
            <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
        @enderror
    </div>

    <!-- Forma de pago -->
    <div>
        <label for="forma_pago" class="block text-xs font-bold uppercase tracking-wider text-[#00ff41] mb-1">
            <span class="text-green-500/70">></span> Forma de pago *
        </label>
        <select name="forma_pago" id="forma_pago" required
                class="cyber-input block w-full rounded-md px-3 py-2 text-sm">
            <option value="" class="bg-black text-green-400">-- Selecciona una opción --</option>
            @foreach (['efectivo' => 'Efectivo', 'credito' => 'Crédito', 'debito' => 'Débito'] as $valor => $etiqueta)
                <option value="{{ $valor }}" class="bg-black text-[#00ff41]"
                    {{ old('forma_pago', $gasto->forma_pago ?? '') === $valor ? 'selected' : '' }}>
                    {{ $etiqueta }}
                </option>
            @endforeach
        </select>
        @error('forma_pago')
            <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
        @enderror
    </div>
</div>

<!-- Descripción -->
<div class="mt-4 font-mono">
    <label for="descripcion" class="block text-xs font-bold uppercase tracking-wider text-[#00ff41] mb-1">
        <span class="text-green-500/70">></span> Descripción *
    </label>
    <input type="text" name="descripcion" id="descripcion" required maxlength="255"
           value="{{ old('descripcion', $gasto->descripcion ?? '') }}"
           placeholder="Ej. Compra de despensa"
           class="cyber-input block w-full rounded-md px-3 py-2 text-sm">
    @error('descripcion')
        <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
    @enderror
</div>

<!-- Monto -->
<div class="mt-4 font-mono">
    <label for="monto" class="block text-xs font-bold uppercase tracking-wider text-[#00ff41] mb-1">
        <span class="text-green-500/70">></span> Monto ($) *
    </label>
    <input type="number" name="monto" id="monto" required min="0.01" step="0.01"
           value="{{ old('monto', $gasto->monto ?? '') }}"
           placeholder="0.00"
           class="cyber-input block w-full rounded-md px-3 py-2 text-sm">
    @error('monto')
        <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
    @enderror
</div>

<!-- Categorías (m:n) -->
<div class="mt-4 font-mono">
    <span class="block text-xs font-bold uppercase tracking-wider text-[#00ff41] mb-2">
        <span class="text-green-500/70">></span> Categorías (selecciona al menos una) *
    </span>
    @php
        $categoriasSeleccionadas = old('categorias', isset($gasto) ? $gasto->categorias->pluck('id')->toArray() : []);
    @endphp
    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
        @foreach ($categorias as $categoria)
            <label class="inline-flex items-center space-x-2 p-2 bg-black/70 border border-green-500/30 rounded hover:border-[#00ff41] cursor-pointer transition">
                <input type="checkbox" name="categorias[]" value="{{ $categoria->id }}"
                       class="categoria-checkbox rounded bg-black border-green-500 text-[#00ff41] focus:ring-[#00ff41]"
                       {{ in_array($categoria->id, $categoriasSeleccionadas) ? 'checked' : '' }}>
                <span class="text-xs text-green-300">{{ $categoria->nombre }}</span>
            </label>
        @endforeach
    </div>
    <p id="error-categorias" class="mt-1 text-xs text-rose-400 hidden">[!] Debes seleccionar al menos una categoría.</p>
    @error('categorias')
        <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
    @enderror
</div>

<!-- Imagen (máx. 10 MB) -->
<div class="mt-4 font-mono">
    <label for="imagen" class="block text-xs font-bold uppercase tracking-wider text-[#00ff41] mb-1">
        <span class="text-green-500/70">></span> Comprobante / Imagen (opcional, máx. 10 MB)
    </label>
    <input type="file" name="imagen" id="imagen" accept="image/*"
           class="mt-1 block w-full text-xs text-green-300 file:mr-4 file:py-2 file:px-4 file:rounded file:border file:border-green-500/50 file:text-xs file:font-mono file:font-bold file:bg-black file:text-[#00ff41] hover:file:bg-[#00ff41] hover:file:text-black cursor-pointer">
    <p id="error-imagen" class="mt-1 text-xs text-rose-400 hidden">[!] La imagen no debe superar los 10 MB.</p>
    @error('imagen')
        <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
    @enderror

    @if (isset($gasto) && $gasto->imagen)
        <div class="mt-3">
            <p class="text-xs text-green-400/70 mb-1">> Archivo actual (si subes otro, se reemplazará):</p>
            <img src="{{ asset('storage/' . $gasto->imagen) }}" alt="Comprobante actual" class="h-32 rounded border border-green-500/40 object-cover">
        </div>
    @endif
</div>

<!-- Botones -->
<div class="mt-6 pt-4 border-t border-green-500/20 flex items-center justify-end space-x-3 font-mono">
    <a href="{{ route('gastos.index') }}"
       class="px-4 py-2 bg-black border border-green-500/40 text-green-400 rounded text-xs font-bold uppercase tracking-widest hover:bg-green-500/10 transition">
        [Cancelar]
    </a>
    <button type="submit"
            class="px-4 py-2 bg-[#00ff41]/15 border border-[#00ff41] text-[#00ff41] rounded text-xs font-bold uppercase tracking-widest hover:bg-[#00ff41] hover:text-black transition shadow-[0_0_12px_rgba(0,255,65,0.25)]">
        {{ isset($gasto) ? '[Actualizar Gasto]' : '[Guardar Gasto]' }}
    </button>
</div>

<!-- Validación en el cliente con JavaScript -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('gasto-form');
        const imagenInput = document.getElementById('imagen');
        const errorCategorias = document.getElementById('error-categorias');
        const errorImagen = document.getElementById('error-imagen');

        form.addEventListener('submit', function (e) {
            let valido = true;

            const checkboxes = document.querySelectorAll('.categoria-checkbox:checked');
            if (checkboxes.length === 0) {
                errorCategorias.classList.remove('hidden');
                valido = false;
            } else {
                errorCategorias.classList.add('hidden');
            }

            if (imagenInput.files.length > 0 && imagenInput.files[0].size > 10 * 1024 * 1024) {
                errorImagen.classList.remove('hidden');
                valido = false;
            } else {
                errorImagen.classList.add('hidden');
            }

            if (!valido) {
                e.preventDefault();
            }
        });
    });
</script>