<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Mouvements de stock</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <x-flash />

            <form method="GET" class="mb-4 flex flex-wrap items-end gap-3 bg-white p-4 shadow-sm sm:rounded-lg">
                <div>
                    <x-input-label for="produit_id" value="Produit" />
                    <select id="produit_id" name="produit_id" class="mt-1 border-gray-300 rounded-md shadow-sm">
                        <option value="">Tous</option>
                        @foreach ($produits as $p)
                            <option value="{{ $p->id }}" @selected($produitId === (int) $p->id)>{{ $p->nom }} ({{ $p->code }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="type" value="Type" />
                    <select id="type" name="type" class="mt-1 border-gray-300 rounded-md shadow-sm">
                        <option value="">Tous</option>
                        @foreach (\App\Enums\TypeMouvement::cases() as $t)
                            <option value="{{ $t->value }}" @selected($type === $t)>{{ $t->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="du" value="Du" />
                    <x-text-input id="du" name="du" type="date" class="mt-1" :value="$debut" />
                </div>
                <div>
                    <x-input-label for="au" value="Au" />
                    <x-text-input id="au" name="au" type="date" class="mt-1" :value="$fin" />
                </div>
                <div>
                    <x-input-label for="sens" value="Ordre" />
                    <select id="sens" name="sens" class="mt-1 border-gray-300 rounded-md shadow-sm">
                        <option value="desc" @selected($sens === 'desc')>Plus récents d'abord</option>
                        <option value="asc" @selected($sens === 'asc')>Plus anciens d'abord</option>
                    </select>
                </div>
                <x-primary-button>Filtrer</x-primary-button>
            </form>

            <div class="bg-white shadow-sm sm:rounded-lg overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Date</th>
                            <th class="px-4 py-3">Produit</th>
                            <th class="px-4 py-3">Type</th>
                            <th class="px-4 py-3">Origine</th>
                            <th class="px-4 py-3 text-right">Quantité</th>
                            <th class="px-4 py-3 text-right">Avant → après</th>
                            <th class="px-4 py-3">Par</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($mouvements as $m)
                            <tr>
                                <td class="px-4 py-3">{{ $m->date_mouvement->format('d/m/Y H:i') }}</td>
                                <td class="px-4 py-3"><a class="text-indigo-600 hover:underline" href="{{ route('produits.show', $m->produit_id) }}">{{ $m->produit->nom }}</a></td>
                                <td class="px-4 py-3">{{ $m->type->label() }}</td>
                                <td class="px-4 py-3">{{ $m->origine->label() }}</td>
                                <td class="px-4 py-3 text-right">{{ $m->quantite }}</td>
                                <td class="px-4 py-3 text-right">{{ $m->quantite_avant }} → {{ $m->quantite_apres }}</td>
                                <td class="px-4 py-3">{{ $m->user?->name ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">Aucun mouvement trouvé.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $mouvements->links() }}</div>
        </div>
    </div>
</x-app-layout>
