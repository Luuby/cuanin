<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-8 py-3.5 bg-emerald-600 border border-transparent rounded-2xl font-extrabold text-sm text-white uppercase tracking-widest hover:bg-emerald-700 focus:bg-emerald-700 active:bg-emerald-800 focus:outline-none focus:ring-4 focus:ring-emerald-500/20 transition-all duration-200 shadow-lg shadow-emerald-200']) }}>
    {{ $slot }}
</button>
