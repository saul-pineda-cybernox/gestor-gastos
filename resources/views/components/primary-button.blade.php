<button {{ $attributes->merge([
    'type' => 'submit',
    'class' => 'inline-flex items-center px-4 py-2 bg-[#00ff41]/15 border border-[#00ff41] rounded-md font-mono font-bold text-xs text-[#00ff41] uppercase tracking-widest hover:bg-[#00ff41] hover:text-black focus:outline-none focus:ring-2 focus:ring-[#00ff41] transition ease-in-out duration-150 shadow-[0_0_12px_rgba(0,255,65,0.25)]'
]) }}>
    {{ $slot }}
</button>