@php $classe = 'mt-1 block w-full border-gray-300 rounded-md shadow-sm'; @endphp
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display font-extrabold text-2xl text-forest">Récoltes</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <x-flash />

            @can('create', \App\Models\Recolte::class)
                @if ($campagnes->isEmpty() || $produits->isEmpty())
                    <p class="rounded-xl bg-white p-4 text-sm text-gray-600 shadow-sm">Pour saisir une récolte, il faut une campagne « en cours » et un produit de catégorie « Produit fini ».</p>
                @else
                    <form method="POST" action="{{ route('recoltes.store') }}" class="grid grid-cols-1 gap-4 rounded-xl bg-white p-6 shadow-sm sm:grid-cols-2 lg:grid-cols-4">
                        @csrf
                        <div>
                            <x-input-label for="campagne_id" value="Campagne" />
                            <select id="campagne_id" name="campagne_id" class="{{ $classe }}">
                                @foreach ($campagnes as $c)
                                    <option value="{{ $c->id }}" @selected((int) old('campagne_id') === $c->id)>{{ $c->nom }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('campagne_id')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="produit_id" value="Produit récolté" />
                            <select id="produit_id" name="produit_id" class="{{ $classe }}">
                                @foreach ($produits as $p)
                                    <option value="{{ $p->id }}" @selected((int) old('produit_id') === $p->id)>{{ $p->nom }} ({{ $p->unite->label() }})</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('produit_id')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="date_recolte" value="Date" />
                            <x-text-input id="date_recolte" name="date_recolte" type="date" class="mt-1 block w-full" :value="old('date_recolte', now()->toDateString())" required />
                            <x-input-error :messages="$errors->get('date_recolte')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="quantite" value="Quantité" />
                            <x-text-input id="quantite" name="quantite" type="number" step="0.001" min="0.001" class="mt-1 block w-full" :value="old('quantite')" required />
                            <x-input-error :messages="$errors->get('quantite')" class="mt-2" />
                        </div>
                        <div class="sm:col-span-2 lg:col-span-3">
                            <x-input-label for="observations" value="Observations" />
                            <x-text-input id="observations" name="observations" type="text" class="mt-1 block w-full" :value="old('observations')" />
                        </div>
                        <div class="self-end"><x-primary-button>Enregistrer la récolte</x-primary-button></div>
                    </form>
                @endif
            @endcan

            <div class="overflow-x-auto rounded-xl bg-white shadow-sm">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Date</th>
                            <th class="px-4 py-3">Campagne</th>
                            <th class="px-4 py-3">Produit</th>
                            <th class="px-4 py-3 text-right">Quantité</th>
                            <th class="px-4 py-3">Auteur</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($recoltes as $recolte)
                            <tr>
                                <td class="px-4 py-3">{{ $recolte->date_recolte->format('d/m/Y') }}</td>
                                <td class="px-4 py-3">{{ $recolte->campagne?->nom }}</td>
                                <td class="px-4 py-3">{{ $recolte->produit?->nom }}</td>
                                <td class="px-4 py-3 text-right">{{ (float) $recolte->quantite }} {{ $recolte->produit?->unite->label() }}</td>
                                <td class="px-4 py-3">{{ $recolte->user?->name }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">Aucune récolte enregistrée.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div>{{ $recoltes->links() }}</div>
        </div>
    </div>
</x-app-layout>
