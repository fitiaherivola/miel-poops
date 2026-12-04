<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Campagnes</h2>
            @can('create', \App\Models\Campagne::class)
                <a href="{{ route('campagnes.create') }}"><x-primary-button type="button">Nouvelle campagne</x-primary-button></a>
            @endcan
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <x-flash />

            <form method="GET" class="mb-4 flex flex-wrap items-end gap-3 bg-white p-4 shadow-sm sm:rounded-lg">
                <div>
                    <x-input-label for="rucher_id" value="Rucher" />
                    <select id="rucher_id" name="rucher_id" class="mt-1 border-gray-300 rounded-md shadow-sm">
                        <option value="">Tous</option>
                        @foreach ($ruchers as $r)
                            <option value="{{ $r->id }}" @selected($rucherId === $r->id)>{{ $r->nom }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="type_production" value="Production" />
                    <select id="type_production" name="type_production" class="mt-1 border-gray-300 rounded-md shadow-sm">
                        <option value="">Toutes</option>
                        @foreach (\App\Enums\TypeProduction::cases() as $p)
                            <option value="{{ $p->value }}" @selected($production === $p)>{{ $p->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <x-input-label for="statut" value="Statut" />
                    <select id="statut" name="statut" class="mt-1 border-gray-300 rounded-md shadow-sm">
                        <option value="">Tous</option>
                        @foreach (\App\Enums\StatutCampagne::cases() as $s)
                            <option value="{{ $s->value }}" @selected($statut === $s)>{{ $s->label() }}</option>
                        @endforeach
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
                            <th class="px-4 py-3">Rucher</th>
                            <th class="px-4 py-3">Production</th>
                            <th class="px-4 py-3">Période prévue</th>
                            <th class="px-4 py-3">Statut</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($campagnes as $campagne)
                            <tr>
                                <td class="px-4 py-3 font-mono">{{ $campagne->code }}</td>
                                <td class="px-4 py-3">{{ $campagne->nom }}</td>
                                <td class="px-4 py-3">{{ $campagne->rucher?->nom ?? '—' }}</td>
                                <td class="px-4 py-3">{{ $campagne->type_production->label() }}</td>
                                <td class="px-4 py-3">{{ $campagne->date_debut->format('d/m/Y') }} – {{ $campagne->date_fin_prevue->format('d/m/Y') }}</td>
                                <td class="px-4 py-3">{{ $campagne->statut->label() }}</td>
                                <td class="px-4 py-3 text-right">
                                    <a class="text-indigo-600 hover:underline" href="{{ route('campagnes.show', $campagne) }}">Voir</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">Aucune campagne trouvée.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $campagnes->links() }}</div>
        </div>
    </div>
</x-app-layout>
