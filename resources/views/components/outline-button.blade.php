<button {{ $attributes->merge(['class' => 'w-full text-sm rounded-md border-2 border-green-600 dark:border-green-400 py-4 font-semibold text-green-700 dark:text-green-300  cursor-pointer']) }}>
    {{ $slot }}
</button>