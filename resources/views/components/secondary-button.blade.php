<button {{ $attributes->merge(['type' => 'button', 'class' => 'app-btn border border-blue-100 bg-white text-slate-600 hover:bg-blue-50']) }}>
    {{ $slot }}
</button>
