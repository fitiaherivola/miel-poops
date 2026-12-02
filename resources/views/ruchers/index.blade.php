<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Ruchers</h2>
            @can('create', \App\Models\Rucher::class)
                <a href="{{ route('ruchers.create') }}"><x-primary-button type="button">Nouveau rucher</x-primary-button></a>
            @endcan
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <x-flash />

            <form method="GET" class="mb-4 flex flex-wrap items-end gap-3 bg-white p-4 shadow-sm sm:rounded-lg">
                <div>
                    <x-input-label for="q" value="Recherche" />
                    <x-text-input id="q" name="q" type="text" class="mt-1" :value="$recherche" placeholder="nom, code, lieu" />
                </div>
                <div>
                    <x-input-label for="etat" value="État" />
                    <select id="etat" name="etat" class="mt-1 border-gray-300 rounded-md shadow-sm">
                        <option value="">Tous</option>
                        @foreach (\App\Enums\EtatRucher::cases() as $e)
                            <option value="{{ $e->value }}" @selected($etat === $e)>{{ $e->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="tri" value="Trier par" />
                    <select id="tri" name="tri" class="mt-1 border-gray-300 rounded-md shadow-sm">
                        @foreach (['nom' => 'Nom', 'code' => 'Code', 'capacite_max' => 'Capacité', 'created_at' => 'Date de création'] as $valeur => $libelle)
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
                            <th class="px-4 py-3">Localisation</th>
                            <th class="px-4 py-3">Ruches</th>
                            <th class="px-4 py-3">État</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($ruchers as $rucher)
                            <tr>
                                <td class="px-4 py-3 font-mono">{{ $rucher->code }}</td>
                                <td class="px-4 py-3">{{ $rucher->nom }}</td>
                                <td class="px-4 py-3">{{ $rucher->localisation }}</td>
                                <td class="px-4 py-3">{{ $rucher->ruches_count }} / {{ $rucher->capacite_max }}</td>
                                <td class="px-4 py-3">{{ $rucher->etat->label() }}</td>
                                <td class="px-4 py-3 text-right">
                                    <a class="text-indigo-600 hover:underline" href="{{ route('ruchers.show', $rucher) }}">Voir</a>
                                    @can('update', $rucher)
                                        · <a class="text-indigo-600 hover:underline" href="{{ route('ruchers.edit', $rucher) }}">Modifier</a>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-6 text-center text-gray-500">Aucun rucher trouvé.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $ruchers->links() }}</div>
        </div>
    </div>
</x-app-layout>
