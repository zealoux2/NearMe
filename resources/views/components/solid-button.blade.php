<button {{ $attributes->merge(['class' => 'w-full text-sm rounded bg-green-600 py-4 font-semibold text-white hover:bg-green-700 cursor-pointer']) }}>
    {{ $slot }}
</button>