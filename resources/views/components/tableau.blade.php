<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display font-extrabold text-2xl text-forest leading-tight">{{ $titre ?? "Tableau de bord" }}</h2>
        <p class="text-sm text-gray-500">{{ Auth::user()->exploitation?->nom ?? 'Plateforme' }} · {{ Auth::user()->role->label() }}</p>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <x-flash />
            {{ $slot }}
        </div>
    </div>
</x-app-layout>
