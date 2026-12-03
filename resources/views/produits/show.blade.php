<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $produit->nom }} <span class="text-gray-400 font-mono text-base">{{ $produit->code }}</span>
            </h2>
            <div class="flex items-center gap-2">
                @can('update', $produit)
                    <a href="{{ route('produits.edit', $produit) }}"><x-secondary-button type="button">Modifier</x-secondary-button></a>
                    <form method="POST" action="{{ route('produits.archivage', $produit) }}">
                        @csrf
                        @method('PATCH')
                        <x-secondary-button type="submit">{{ $produit->actif ? 'Archiver' : 'Réactiver' }}</x-secondary-button>
                    </form>
                @endcan
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash />

            <div class="bg-white p-6 shadow-sm sm:rounded-lg grid grid-cols-1 gap-4 sm:grid-cols-4 text-sm">
                <div><span class="text-gray-500">Catégorie</span><br>{{ $produit->categorie->label() }}</div>
                <div>
                    <span class="text-gray-500">Quantité disponible</span><br>
                    <span class="text-lg font-semibold {{ $produit->actif && $produit->estSousSeuil() ? 'text-red-600' : '' }}">{{ $produit->quantite_disponible }}</span>
                    {{ $produit->unite->label() }}
                </div>
                <div><span class="text-gray-500">Seuil d'alerte</span><br>{{ $produit->seuil_minimum }} {{ $produit->unite->label() }}</div>
                <div><span class="text-gray-500">Prix de référence</span><br>{{ $produit->prix_reference !== null ? number_format((float) $produit->prix_reference, 2, ',', ' ') : '—' }}</div>
                @unless ($produit->actif)
                    <div class="sm:col-span-4 text-gray-500">Produit archivé : aucun mouvement n'est possible tant qu'il n'est pas réactivé.</div>
                @endunless
            </div>

            @can('create', \App\Models\MouvementStock::class)
                @if ($produit->actif)
                    @include('produits._formulaires-stock')
                @endif
            @endcan

            @include('produits._mouvements')
        </div>
    </div>
</x-app-layout>
