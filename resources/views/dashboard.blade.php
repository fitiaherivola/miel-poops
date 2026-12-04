<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display font-extrabold text-2xl text-forest leading-tight">Tableau de bord</h2>
        @if (Auth::user()->exploitation)
            <p class="text-sm text-gray-500">{{ Auth::user()->exploitation->nom }} · {{ Auth::user()->role->label() }}</p>
        @endif
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <x-flash />

            @if (! $aAcces)
                <div class="rounded-xl bg-white p-6 shadow-sm">
                    <p class="font-semibold">Aucune donnée d'exploitation à afficher.</p>
                    <p class="mt-1 text-sm text-gray-600">Votre compte n'est pas rattaché à une exploitation, ou son rôle ne donne pas accès aux données métier.</p>
                </div>
            @else
                <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
                    @foreach ($indicateurs as [$libelle, $valeur, $lien])
                        <a href="{{ $lien }}" class="rounded-xl border-t-4 border-miel bg-white p-5 shadow-sm transition hover:shadow-md">
                            <p class="text-sm text-gray-500">{{ $libelle }}</p>
                            <p class="font-display text-3xl font-extrabold text-forest">{{ $valeur }}</p>
                        </a>
                    @endforeach
                </div>

                @if ($bilan)
                    <div class="grid grid-cols-1 gap-4 rounded-xl bg-forest p-6 text-white shadow-sm sm:grid-cols-3">
                        @foreach (['recettes' => 'Recettes', 'depenses' => 'Dépenses', 'marge' => 'Marge simplifiée'] as $cle => $libelle)
                            <div>
                                <p class="text-sm text-miel-clair">{{ $libelle }}</p>
                                <p class="font-display text-2xl font-bold">{{ number_format((float) $bilan[$cle], 0, ',', ' ') }} Ar</p>
                            </div>
                        @endforeach
                    </div>
                @endif

                <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                    <section class="rounded-xl bg-white p-5 shadow-sm">
                        <h3 class="font-display font-bold text-forest">Campagnes en cours</h3>
                        <ul class="mt-3 divide-y divide-gray-100 text-sm">
                            @forelse ($campagnes as $campagne)
                                <li class="flex justify-between gap-3 py-2">
                                    <a class="font-medium hover:underline" href="{{ route('campagnes.show', $campagne) }}">{{ $campagne->nom }}</a>
                                    <span class="text-right text-gray-500">{{ $campagne->rucher?->nom }} · fin le {{ $campagne->date_fin_prevue->format('d/m/Y') }}</span>
                                </li>
                            @empty
                                <li class="py-2 text-gray-500">Aucune campagne en cours.</li>
                            @endforelse
                        </ul>
                    </section>

                    <section class="rounded-xl bg-white p-5 shadow-sm">
                        <h3 class="font-display font-bold text-forest">Stocks critiques</h3>
                        <ul class="mt-3 divide-y divide-gray-100 text-sm">
                            @forelse ($critiques as $produit)
                                <li class="flex justify-between gap-3 py-2">
                                    <a class="font-medium hover:underline" href="{{ route('produits.show', $produit) }}">{{ $produit->nom }}</a>
                                    <span class="rounded-full bg-red-50 px-3 text-red-700">{{ (float) $produit->quantite_disponible }} / {{ (float) $produit->seuil_minimum }} {{ $produit->unite->label() }}</span>
                                </li>
                            @empty
                                <li class="py-2 text-gray-500">Tous les stocks sont au-dessus de leur seuil.</li>
                            @endforelse
                        </ul>
                    </section>

                    <section class="rounded-xl bg-white p-5 shadow-sm lg:col-span-2">
                        <h3 class="font-display font-bold text-forest">Dernières activités</h3>
                        <ul class="mt-3 divide-y divide-gray-100 text-sm">
                            @forelse ($activites as $activite)
                                <li class="flex flex-wrap justify-between gap-2 py-2">
                                    <a class="font-medium hover:underline" href="{{ route('activites.show', $activite) }}">{{ $activite->type->label() }}</a>
                                    <span class="text-gray-500">{{ $activite->rucher?->nom ?? '—' }} · {{ $activite->user?->name }} · {{ $activite->date_activite->format('d/m/Y') }}</span>
                                </li>
                            @empty
                                <li class="py-2 text-gray-500">Aucune activité enregistrée.</li>
                            @endforelse
                        </ul>
                    </section>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
