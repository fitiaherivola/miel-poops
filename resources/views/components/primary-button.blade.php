<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-miel border border-transparent rounded-md font-semibold text-sm text-propolis hover:bg-miel-clair focus:bg-miel-clair active:bg-miel focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
