@php
    use App\Enums\StatutCampagne;
    $statut = $campagne->statut;
@endphp
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $campagne->nom }} <span class="text-gray-400 font-mono text-base">{{ $campagne->code }}</span>
            </h2>
            @can('update', $campagne)
                <div class="flex items-center gap-2">
                    <a href="{{ route('campagnes.edit', $campagne) }}"><x-secondary-button type="button">Modifier</x-secondary-button></a>
                    @if ($statut === StatutCampagne::Prevue)
                        <form method="POST" action="{{ route('campagnes.demarrer', $campagne) }}">
                            @csrf @method('PATCH')
                            <x-primary-button>Démarrer</x-primary-button>
                        </form>
                    @endif
                    @if ($statut === StatutCampagne::EnCours)
                        <form method="POST" action="{{ route('campagnes.terminer', $campagne) }}" onsubmit="return confirm('Terminer cette campagne ?')">
                            @csrf @method('PATCH')
                            <x-primary-button>Terminer</x-primary-button>
                        </form>
                    @endif
                    @if (in_array($statut, [StatutCampagne::Prevue, StatutCampagne::EnCours], true))
                        <form method="POST" action="{{ route('campagnes.annuler', $campagne) }}" onsubmit="return confirm('Annuler cette campagne ?')">
                            @csrf @method('PATCH')
                            <x-danger-button>Annuler la campagne</x-danger-button>
                        </form>
                    @endif
                </div>
            @endcan
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash />

            <div class="bg-white p-6 shadow-sm sm:rounded-lg grid grid-cols-1 gap-4 sm:grid-cols-3 text-sm">
                <div><span class="text-gray-500">Rucher</span><br>{{ $campagne->rucher?->nom ?? '—' }}</div>
                <div><span class="text-gray-500">Production</span><br>{{ $campagne->type_production->label() }}</div>
                <div><span class="text-gray-500">Statut</span><br>{{ $statut->label() }}</div>
                <div><span class="text-gray-500">Début</span><br>{{ $campagne->date_debut->format('d/m/Y') }}</div>
                <div><span class="text-gray-500">Fin prévue</span><br>{{ $campagne->date_fin_prevue->format('d/m/Y') }}</div>
                <div><span class="text-gray-500">Fin réelle</span><br>{{ $campagne->date_fin_reelle?->format('d/m/Y') ?? '—' }}</div>
                @if ($campagne->observations)
                    <div class="sm:col-span-3"><span class="text-gray-500">Observations</span><br>{{ $campagne->observations }}</div>
                @endif
            </div>

            @if ($bilan)
                <div class="bg-white p-6 shadow-sm sm:rounded-lg grid grid-cols-1 gap-4 sm:grid-cols-3 text-sm">
                    @foreach (['depenses' => 'Dépenses', 'recettes' => 'Recettes', 'marge' => 'Marge simplifiée'] as $cle => $libelle)
                        <div>
                            <span class="text-gray-500">{{ $libelle }}</span><br>
                            <span class="text-lg font-semibold">{{ number_format((float) $bilan[$cle], 2, ',', ' ') }} Ar</span>
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg overflow-x-auto">
                <div class="px-4 py-3 flex items-center justify-between">
                    <h3 class="font-semibold text-gray-800">Activités de la campagne</h3>
                    @if ($statut === StatutCampagne::EnCours)
                        <a class="text-sm text-indigo-600 hover:underline" href="{{ route('activites.create', ['campagne_id' => $campagne->id]) }}">Nouvelle activité</a>
                    @endif
                </div>
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Date</th>
                            <th class="px-4 py-3">Type</th>
                            <th class="px-4 py-3">Ruche</th>
                            <th class="px-4 py-3">Auteur</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($activites as $activite)
                            <tr>
                                <td class="px-4 py-3">{{ $activite->date_activite->format('d/m/Y') }}</td>
                                <td class="px-4 py-3"><a class="text-indigo-600 hover:underline" href="{{ route('activites.show', $activite) }}">{{ $activite->type->label() }}</a></td>
                                <td class="px-4 py-3">{{ $activite->ruche?->code ?? '—' }}</td>
                                <td class="px-4 py-3">{{ $activite->user?->name ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-6 text-center text-gray-500">Aucune activité enregistrée.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div>{{ $activites->links() }}</div>
        </div>
    </div>
</x-app-layout>
