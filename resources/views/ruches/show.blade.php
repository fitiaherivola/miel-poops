<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Ruche <span class="font-mono">{{ $ruche->code }}</span>
                <span class="text-gray-400 text-base">· {{ $ruche->rucher->nom }}</span>
            </h2>
            @can('update', $ruche)
                <a href="{{ route('ruches.edit', $ruche) }}"><x-secondary-button type="button">Modifier</x-secondary-button></a>
            @endcan
        </div>
    </x-slot>

    @php $classeSelect = 'mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm'; @endphp

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash />

            <div class="bg-white p-6 shadow-sm sm:rounded-lg grid grid-cols-1 gap-4 sm:grid-cols-3 text-sm">
                <div><span class="text-gray-500">Rucher</span><br><a class="text-indigo-600 hover:underline" href="{{ route('ruchers.show', $ruche->rucher) }}">{{ $ruche->rucher->code }} — {{ $ruche->rucher->nom }}</a></div>
                <div><span class="text-gray-500">Type</span><br>{{ $ruche->type->label() }}</div>
                <div><span class="text-gray-500">Statut</span><br>{{ $ruche->statut->label() }}</div>
                <div><span class="text-gray-500">Nom / numéro</span><br>{{ $ruche->nom ?? '—' }}</div>
                <div><span class="text-gray-500">Installée le</span><br>{{ $ruche->date_installation?->format('d/m/Y') ?? '—' }}</div>
                <div><span class="text-gray-500">État général</span><br>{{ $ruche->etat_general ?? '—' }}</div>
                @if ($ruche->observations)
                    <div class="sm:col-span-3"><span class="text-gray-500">Observations</span><br>{{ $ruche->observations }}</div>
                @endif
            </div>

            {{-- Colonie active --}}
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h3 class="font-semibold text-gray-800 mb-3">Colonie active</h3>

                @if ($ruche->colonieActive)
                    @php $colonie = $ruche->colonieActive; @endphp
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-4 text-sm">
                        <div><span class="text-gray-500">Identifiant</span><br><span class="font-mono">{{ $colonie->identifiant }}</span></div>
                        <div><span class="text-gray-500">État</span><br>{{ $colonie->etat->label() }}</div>
                        <div><span class="text-gray-500">Développement</span><br>{{ $colonie->niveau_developpement ? $colonie->niveau_developpement.' / 5' : '—' }}</div>
                        <div><span class="text-gray-500">Reine</span><br>{{ $colonie->reine_annee ?? '—' }}{{ $colonie->reine_origine ? ' · '.$colonie->reine_origine : '' }}</div>
                    </div>

                    @can('update', $colonie)
                        <form method="POST" action="{{ route('colonies.terminer', $colonie) }}" class="mt-4 flex flex-wrap items-end gap-3"
                              onsubmit="return confirm('Clôturer cette colonie ? Elle restera dans l\'historique de la ruche.');">
                            @csrf
                            @method('PATCH')
                            <div>
                                <x-input-label for="statut_fin" value="Fin de la colonie" />
                                <select id="statut_fin" name="statut" class="mt-1 border-gray-300 rounded-md shadow-sm">
                                    <option value="essaimee">Essaimée</option>
                                    <option value="morte">Morte</option>
                                    <option value="fusionnee">Fusionnée</option>
                                </select>
                            </div>
                            <x-secondary-button type="submit">Clôturer la colonie</x-secondary-button>
                        </form>
                    @endcan
                @elseif ($ruche->statut === \App\Enums\StatutRuche::Active)
                    <p class="text-sm text-gray-500 mb-4">Aucune colonie n'est installée dans cette ruche.</p>

                    @can('create', \App\Models\Colonie::class)
                        <form method="POST" action="{{ route('ruches.colonies.store', $ruche) }}" class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                            @csrf
                            <div>
                                <x-input-label for="identifiant" value="Identifiant" />
                                <x-text-input id="identifiant" name="identifiant" type="text" class="mt-1 block w-full" :value="old('identifiant')" required />
                                <x-input-error :messages="$errors->get('identifiant')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="date_installation" value="Date d'installation" />
                                <x-text-input id="date_installation" name="date_installation" type="date" class="mt-1 block w-full" :value="old('date_installation', now()->format('Y-m-d'))" required />
                                <x-input-error :messages="$errors->get('date_installation')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="etat" value="État" />
                                <select id="etat" name="etat" class="{{ $classeSelect }}" required>
                                    @foreach (\App\Enums\EtatColonie::cases() as $etat)
                                        <option value="{{ $etat->value }}" @selected(old('etat', 'moyenne') === $etat->value)>{{ $etat->label() }}</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('etat')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="niveau_developpement" value="Développement (1 à 5)" />
                                <x-text-input id="niveau_developpement" name="niveau_developpement" type="number" min="1" max="5" class="mt-1 block w-full" :value="old('niveau_developpement')" />
                                <x-input-error :messages="$errors->get('niveau_developpement')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="reine_annee" value="Année de la reine" />
                                <x-text-input id="reine_annee" name="reine_annee" type="number" class="mt-1 block w-full" :value="old('reine_annee')" />
                                <x-input-error :messages="$errors->get('reine_annee')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="reine_origine" value="Origine de la reine" />
                                <x-text-input id="reine_origine" name="reine_origine" type="text" class="mt-1 block w-full" :value="old('reine_origine')" />
                                <x-input-error :messages="$errors->get('reine_origine')" class="mt-2" />
                            </div>
                            <div class="sm:col-span-3">
                                <x-primary-button>Installer la colonie</x-primary-button>
                            </div>
                        </form>
                    @endcan
                @else
                    <p class="text-sm text-gray-500">Cette ruche est {{ mb_strtolower($ruche->statut->label()) }} : on ne peut pas y installer de colonie.</p>
                @endif
            </div>

            {{-- Historique --}}
            <div class="bg-white shadow-sm sm:rounded-lg overflow-x-auto">
                <h3 class="px-4 py-3 font-semibold text-gray-800 border-b border-gray-100">Historique des colonies</h3>
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr><th class="px-4 py-3">Identifiant</th><th class="px-4 py-3">Installée le</th><th class="px-4 py-3">État</th><th class="px-4 py-3">Statut</th></tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($ruche->colonies as $c)
                            <tr>
                                <td class="px-4 py-3 font-mono">{{ $c->identifiant }}</td>
                                <td class="px-4 py-3">{{ $c->date_installation->format('d/m/Y') }}</td>
                                <td class="px-4 py-3">{{ $c->etat->label() }}</td>
                                <td class="px-4 py-3">{{ $c->statut->label() }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-6 text-center text-gray-500">Aucune colonie enregistrée.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
