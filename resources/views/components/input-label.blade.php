@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-mono font-semibold text-xs uppercase tracking-wider text-[#00ff41] mb-1']) }}>
    <span class="text-green-500/70">&gt;</span> {{ $value ?? $slot }}
</label>