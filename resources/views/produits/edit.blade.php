<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Modifier {{ $produit->nom }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <form method="POST" action="{{ route('produits.update', $produit) }}" class="bg-white p-6 shadow-sm sm:rounded-lg">
                @csrf
                @method('PUT')
                @include('produits._form')
                <div class="mt-6 flex items-center gap-3">
                    <x-primary-button>Mettre à jour</x-primary-button>
                    <a class="text-sm text-gray-600 hover:underline" href="{{ route('produits.show', $produit) }}">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
