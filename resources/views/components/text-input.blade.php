@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge([
    'class' => 'cyber-input rounded-md shadow-sm w-full px-3 py-2 text-sm focus:outline-none'
]) !!}>