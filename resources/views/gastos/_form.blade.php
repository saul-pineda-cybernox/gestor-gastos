@if ($errors->any())
    <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-md">
        <p class="font-semibold mb-1">Por favor corrige los siguientes errores:</p>
        <ul class="list-disc list-inside text-sm">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <!-- Fecha -->
    <div>
        <label for="fecha" class="block text-sm font-medium text-gray-700">Fecha *</label>
        <input type="date" name="fecha" id="fecha" required
               value="{{ old('fecha', isset($gasto) ? $gasto->fecha->format('Y-m-d') : date('Y-m-d')) }}"
               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        @error('fecha')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Forma de pago -->
    <div>
        <label for="forma_pago" class="block text-sm font-medium text-gray-700">Forma de pago *</label>
        <select name="forma_pago" id="forma_pago" required
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            <option value="">Selecciona una opción</option>
            @foreach (['efectivo' => 'Efectivo', 'credito' => 'Crédito', 'debito' => 'Débito'] as $valor => $etiqueta)
                <option value="{{ $valor }}"
                    {{ old('forma_pago', $gasto->forma_pago ?? '') === $valor ? 'selected' : '' }}>
                    {{ $etiqueta }}
                </option>
            @endforeach
        </select>
        @error('forma_pago')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>

<!-- Descripción -->
<div class="mt-4">
    <label for="descripcion" class="block text-sm font-medium text-gray-700">Descripción *</label>
    <input type="text" name="descripcion" id="descripcion" required maxlength="255"
           value="{{ old('descripcion', $gasto->descripcion ?? '') }}"
           placeholder="Ej. Compra de despensa"
           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
    @error('descripcion')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<!-- Monto -->
<div class="mt-4">
    <label for="monto" class="block text-sm font-medium text-gray-700">Monto ($) *</label>
    <input type="number" name="monto" id="monto" required min="0.01" step="0.01"
           value="{{ old('monto', $gasto->monto ?? '') }}"
           placeholder="0.00"
           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
    @error('monto')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<!-- Categorías (m:n) -->
<div class="mt-4">
    <span class="block text-sm font-medium text-gray-700 mb-2">Categorías (selecciona al menos una) *</span>
    @php
        $categoriasSeleccionadas = old('categorias', isset($gasto) ? $gasto->categorias->pluck('id')->toArray() : []);
    @endphp
    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
        @foreach ($categorias as $categoria)
            <label class="inline-flex items-center space-x-2 p-2 border rounded-md hover:bg-gray-50 cursor-pointer">
                <input type="checkbox" name="categorias[]" value="{{ $categoria->id }}"
                       class="categoria-checkbox rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                       {{ in_array($categoria->id, $categoriasSeleccionadas) ? 'checked' : '' }}>
                <span class="text-sm text-gray-700">{{ $categoria->nombre }}</span>
            </label>
        @endforeach
    </div>
    <p id="error-categorias" class="mt-1 text-sm text-red-600 hidden">Debes seleccionar al menos una categoría.</p>
    @error('categorias')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<!-- Imagen (máx. 10 MB) -->
<div class="mt-4">
    <label for="imagen" class="block text-sm font-medium text-gray-700">Comprobante / Imagen (opcional, máx. 10 MB)</label>
    <input type="file" name="imagen" id="imagen" accept="image/*"
           class="mt-1 block w-full text-sm text-gray-700 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
    <p id="error-imagen" class="mt-1 text-sm text-red-600 hidden">La imagen no debe superar los 10 MB.</p>
    @error('imagen')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror

    @if (isset($gasto) && $gasto->imagen)
        <div class="mt-3">
            <p class="text-xs text-gray-500 mb-1">Imagen actual (si subes otra, se reemplazará):</p>
            <img src="{{ asset('storage/' . $gasto->imagen) }}" alt="Comprobante actual" class="h-32 rounded-md border object-cover">
        </div>
    @endif
</div>

<!-- Botones -->
<div class="mt-6 flex items-center justify-end space-x-3">
    <a href="{{ route('gastos.index') }}"
       class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md text-xs font-semibold uppercase tracking-widest hover:bg-gray-300">
        Cancelar
    </a>
    <button type="submit"
            class="px-4 py-2 bg-indigo-600 text-white rounded-md text-xs font-semibold uppercase tracking-widest hover:bg-indigo-700">
        {{ isset($gasto) ? 'Actualizar Gasto' : 'Guardar Gasto' }}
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