<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Nouveau produit</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('produits.store') }}" class="bg-white p-6 shadow-sm sm:rounded-lg">
                @csrf
                @include('produits._form')
                <div class="mt-6 flex items-center gap-3">
                    <x-primary-button>Enregistrer</x-primary-button>
                    <a class="text-sm text-gray-600 hover:underline" href="{{ route('produits.index') }}">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
