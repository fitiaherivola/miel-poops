<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $rucher->nom }} <span class="text-gray-400 font-mono text-base">{{ $rucher->code }}</span></h2>
            @can('update', $rucher)
                <a href="{{ route('ruchers.edit', $rucher) }}"><x-secondary-button type="button">Modifier</x-secondary-button></a>
            @endcan
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash />

            <div class="bg-white p-6 shadow-sm sm:rounded-lg grid grid-cols-1 gap-4 sm:grid-cols-3 text-sm">
                <div><span class="text-gray-500">Localisation</span><br>{{ $rucher->localisation }}</div>
                <div><span class="text-gray-500">Type de site</span><br>{{ $rucher->type_site ?? '—' }}</div>
                <div><span class="text-gray-500">État</span><br>{{ $rucher->etat->label() }}</div>
                <div><span class="text-gray-500">Capacité</span><br>{{ $rucher->ruches->count() }} / {{ $rucher->capacite_max }} ruches</div>
                <div><span class="text-gray-500">Installé le</span><br>{{ $rucher->date_installation?->format('d/m/Y') ?? '—' }}</div>
                <div><span class="text-gray-500">Coordonnées</span><br>{{ $rucher->latitude && $rucher->longitude ? $rucher->latitude.', '.$rucher->longitude : '—' }}</div>
                @if ($rucher->observations)
                    <div class="sm:col-span-3"><span class="text-gray-500">Observations</span><br>{{ $rucher->observations }}</div>
                @endif
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg overflow-x-auto">
                <div class="flex items-center justify-between px-4 py-3 border-b border-gray-100">
                    <h3 class="font-semibold text-gray-800">Ruches du rucher</h3>
                    @if (Route::has('ruches.create'))
                        @can('create', \App\Models\Ruche::class)
                            <a class="text-sm text-indigo-600 hover:underline" href="{{ route('ruches.create', ['rucher_id' => $rucher->id]) }}">Ajouter une ruche</a>
                        @endcan
                    @endif
                </div>
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr><th class="px-4 py-3">Code</th><th class="px-4 py-3">Type</th><th class="px-4 py-3">Statut</th><th class="px-4 py-3">Colonie active</th></tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($rucher->ruches as $ruche)
                            <tr>
                                <td class="px-4 py-3 font-mono"><a class="text-indigo-600 hover:underline" href="{{ route('ruches.show', $ruche) }}">{{ $ruche->code }}</a></td>
                                <td class="px-4 py-3">{{ $ruche->type->label() }}</td>
                                <td class="px-4 py-3">{{ $ruche->statut->label() }}</td>
                                <td class="px-4 py-3">{{ $ruche->colonieActive?->identifiant ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-6 text-center text-gray-500">Aucune ruche dans ce rucher.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
