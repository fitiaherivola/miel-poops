<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Produits et stocks</h2>
            @can('create', \App\Models\Produit::class)
                <a href="{{ route('produits.create') }}"><x-primary-button type="button">Nouveau produit</x-primary-button></a>
            @endcan
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <x-flash />

            <form method="GET" class="mb-4 flex flex-wrap items-end gap-3 bg-white p-4 shadow-sm sm:rounded-lg">
                <div>
                    <x-input-label for="q" value="Recherche" />
                    <x-text-input id="q" name="q" type="text" class="mt-1" :value="$recherche" placeholder="nom ou code" />
                </div>
                <div>
                    <x-input-label for="categorie" value="Catégorie" />
                    <select id="categorie" name="categorie" class="mt-1 border-gray-300 rounded-md shadow-sm">
                        <option value="">Toutes</option>
                        @foreach (\App\Enums\CategorieProduit::cases() as $c)
                            <option value="{{ $c->value }}" @selected($categorie === $c)>{{ $c->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="statut" value="Statut" />
                    <select id="statut" name="statut" class="mt-1 border-gray-300 rounded-md shadow-sm">
                        <option value="">Tous</option>
                        <option value="actifs" @selected($statut === 'actifs')>Actifs</option>
                        <option value="critiques" @selected($statut === 'critiques')>Stock critique</option>
                        <option value="archives" @selected($statut === 'archives')>Archivés</option>
                    </select>
                </div>
                <div>
                    <x-input-label for="tri" value="Trier par" />
                    <select id="tri" name="tri" class="mt-1 border-gray-300 rounded-md shadow-sm">
                        @foreach (['nom' => 'Nom', 'code' => 'Code', 'quantite_disponible' => 'Quantité', 'created_at' => 'Date de création'] as $valeur => $libelle)
                            <option value="{{ $valeur }}" @selected($tri === $valeur)>{{ $libelle }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="sens" value="Ordre" />
                    <select id="sens" name="sens" class="mt-1 border-gray-300 rounded-md shadow-sm">
                        <option value="asc" @selected($sens === 'asc')>Croissant</option>
                        <option value="desc" @selected($sens === 'desc')>Décroissant</option>
                    </select>
                </div>
                <x-primary-button>Filtrer</x-primary-button>
            </form>

            <div class="bg-white shadow-sm sm:rounded-lg overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Code</th>
                            <th class="px-4 py-3">Nom</th>
                            <th class="px-4 py-3">Catégorie</th>
                            <th class="px-4 py-3 text-right">Disponible</th>
                            <th class="px-4 py-3 text-right">Seuil</th>
                            <th class="px-4 py-3">Statut</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($produits as $produit)
                            <tr>
                                <td class="px-4 py-3 font-mono">{{ $produit->code }}</td>
                                <td class="px-4 py-3">{{ $produit->nom }}</td>
                                <td class="px-4 py-3">{{ $produit->categorie->label() }}</td>
                                <td class="px-4 py-3 text-right {{ $produit->actif && $produit->estSousSeuil() ? 'text-red-600 font-semibold' : '' }}">
                                    {{ rtrim(rtrim((string) $produit->quantite_disponible, '0'), '.') ?: '0' }} {{ $produit->unite->label() }}
                                </td>
                                <td class="px-4 py-3 text-right">{{ rtrim(rtrim((string) $produit->seuil_minimum, '0'), '.') ?: '0' }}</td>
                                <td class="px-4 py-3">
                                    @if (! $produit->actif)
                                        <span class="text-gray-500">Archivé</span>
                                    @elseif ($produit->estSousSeuil())
                                        <span class="text-red-600">Critique</span>
                                    @else
                                        Normal
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <a class="text-indigo-600 hover:underline" href="{{ route('produits.show', $produit) }}">Voir</a>
                                    @can('update', $produit)
                                        · <a class="text-indigo-600 hover:underline" href="{{ route('produits.edit', $produit) }}">Modifier</a>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">Aucun produit trouvé.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $produits->links() }}</div>
        </div>
    </div>
</x-app-layout>
