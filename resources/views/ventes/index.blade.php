@php $classe = 'mt-1 block w-full border-gray-300 rounded-md shadow-sm'; @endphp
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display font-extrabold text-2xl text-forest">Ventes</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <x-flash />

            <p class="text-sm"><a class="text-indigo-600 underline" href="{{ route('clients.index') }}">Gérer les clients</a></p>

            @if ($clients->isEmpty() || $produits->isEmpty())
                <p class="rounded-xl bg-white p-4 text-sm text-gray-600 shadow-sm">
                    Pour saisir une vente, il faut au moins un <a class="text-indigo-600 underline" href="{{ route('clients.index') }}">client</a> et un produit fini.
                </p>
            @else
                <form method="POST" action="{{ route('ventes.store') }}" class="rounded-xl bg-white p-6 shadow-sm">
                    @csrf
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                        <div>
                            <x-input-label for="client_id" value="Client" />
                            <select id="client_id" name="client_id" class="{{ $classe }}">
                                @foreach ($clients as $c)
                                    <option value="{{ $c->id }}" @selected((int) old('client_id') === $c->id)>{{ $c->nom }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <x-input-label for="date_vente" value="Date" />
                            <x-text-input id="date_vente" name="date_vente" type="date" class="mt-1 block w-full" :value="old('date_vente', now()->toDateString())" required />
                        </div>
                        <div>
                            <x-input-label for="categorie" value="Type de recette" />
                            <select id="categorie" name="categorie" class="{{ $classe }}">
                                <option value="vente_miel" @selected(old('categorie') === 'vente_miel')>Vente de miel</option>
                                <option value="vente_autres_produits" @selected(old('categorie') === 'vente_autres_produits')>Autres produits apicoles</option>
                            </select>
                        </div>
                    </div>

                    <x-input-error :messages="collect($errors->all())->all()" class="mt-3" />

                    @for ($i = 0; $i < max(3, count(old('lignes', []))); $i++)
                        <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-4">
                            <select name="lignes[{{ $i }}][produit_id]" aria-label="Produit {{ $i + 1 }}" class="sm:col-span-2 border-gray-300 rounded-md shadow-sm">
                                <option value="">— Produit —</option>
                                @foreach ($produits as $p)
                                    <option value="{{ $p->id }}" @selected((int) old("lignes.$i.produit_id") === $p->id)>{{ $p->nom }} ({{ (float) $p->quantite_disponible }} {{ $p->unite->label() }} en stock)</option>
                                @endforeach
                            </select>
                            <x-text-input name="lignes[{{ $i }}][quantite]" type="number" step="0.001" min="0" placeholder="Quantité" aria-label="Quantité {{ $i + 1 }}" :value="old('lignes.'.$i.'.quantite')" />
                            <x-text-input name="lignes[{{ $i }}][prix_unitaire]" type="number" step="0.01" min="0" placeholder="Prix unitaire (Ar)" aria-label="Prix unitaire {{ $i + 1 }}" :value="old('lignes.'.$i.'.prix_unitaire')" />
                        </div>
                    @endfor

                    <div class="mt-4"><x-primary-button>Enregistrer la vente</x-primary-button></div>
                </form>
            @endif

            <div class="overflow-x-auto rounded-xl bg-white shadow-sm">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Date</th>
                            <th class="px-4 py-3">Client</th>
                            <th class="px-4 py-3">Produits</th>
                            <th class="px-4 py-3 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($ventes as $vente)
                            <tr>
                                <td class="px-4 py-3">{{ $vente->date_vente->format('d/m/Y') }}</td>
                                <td class="px-4 py-3">{{ $vente->client?->nom }}</td>
                                <td class="px-4 py-3">
                                    @foreach ($vente->lignes as $ligne)
                                        <div>{{ $ligne->produit?->nom }} : {{ (float) $ligne->quantite }} × {{ number_format((float) $ligne->prix_unitaire, 0, ',', ' ') }}</div>
                                    @endforeach
                                </td>
                                <td class="px-4 py-3 text-right font-semibold">{{ number_format((float) $vente->total, 0, ',', ' ') }} Ar</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-6 text-center text-gray-500">Aucune vente enregistrée.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div>{{ $ventes->links() }}</div>
        </div>
    </div>
</x-app-layout>
