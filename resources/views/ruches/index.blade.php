<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Ruches</h2>
            @can('create', \App\Models\Ruche::class)
                <a href="{{ route('ruches.create') }}"><x-primary-button type="button">Nouvelle ruche</x-primary-button></a>
            @endcan
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <x-flash />

            <form method="GET" class="mb-4 flex flex-wrap items-end gap-3 bg-white p-4 shadow-sm sm:rounded-lg">
                @php $classeSelect = 'mt-1 border-gray-300 rounded-md shadow-sm'; @endphp
                <div>
                    <x-input-label for="q" value="Recherche" />
                    <x-text-input id="q" name="q" type="text" class="mt-1" :value="$recherche" placeholder="code ou nom" />
                </div>
                <div>
                    <x-input-label for="rucher_id" value="Rucher" />
                    <select id="rucher_id" name="rucher_id" class="{{ $classeSelect }}">
                        <option value="">Tous</option>
                        @foreach ($ruchers as $r)
                            <option value="{{ $r->id }}" @selected($rucherId === $r->id)>{{ $r->code }} — {{ $r->nom }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="statut" value="Statut" />
                    <select id="statut" name="statut" class="{{ $classeSelect }}">
                        <option value="">Tous</option>
                        @foreach (\App\Enums\StatutRuche::cases() as $s)
                            <option value="{{ $s->value }}" @selected($statut === $s)>{{ $s->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="type" value="Type" />
                    <select id="type" name="type" class="{{ $classeSelect }}">
                        <option value="">Tous</option>
                        @foreach (\App\Enums\TypeRuche::cases() as $t)
                            <option value="{{ $t->value }}" @selected($type === $t)>{{ $t->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="tri" value="Trier par" />
                    <select id="tri" name="tri" class="{{ $classeSelect }}">
                        @foreach (['code' => 'Code', 'date_installation' => 'Date d\'installation', 'created_at' => 'Date de création'] as $valeur => $libelle)
                            <option value="{{ $valeur }}" @selected($tri === $valeur)>{{ $libelle }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="sens" value="Ordre" />
                    <select id="sens" name="sens" class="{{ $classeSelect }}">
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
                            <th class="px-4 py-3">Rucher</th>
                            <th class="px-4 py-3">Type</th>
                            <th class="px-4 py-3">Statut</th>
                            <th class="px-4 py-3">Colonie active</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($ruches as $ruche)
                            <tr>
                                <td class="px-4 py-3 font-mono">{{ $ruche->code }}</td>
                                <td class="px-4 py-3">{{ $ruche->rucher->nom }}</td>
                                <td class="px-4 py-3">{{ $ruche->type->label() }}</td>
                                <td class="px-4 py-3">{{ $ruche->statut->label() }}</td>
                                <td class="px-4 py-3">{{ $ruche->colonieActive?->identifiant ?? '—' }}</td>
                                <td class="px-4 py-3 text-right">
                                    <a class="text-indigo-600 hover:underline" href="{{ route('ruches.show', $ruche) }}">Voir</a>
                                    @can('update', $ruche)
                                        · <a class="text-indigo-600 hover:underline" href="{{ route('ruches.edit', $ruche) }}">Modifier</a>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-6 text-center text-gray-500">Aucune ruche trouvée.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $ruches->links() }}</div>
        </div>
    </div>
</x-app-layout>
