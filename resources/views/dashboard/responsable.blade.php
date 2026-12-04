<x-tableau titre="Pilotage de l'exploitation">
    <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
        @foreach ($chiffres as [$libelle, $valeur, $lien])
            <x-chiffre :libelle="$libelle" :valeur="$valeur" :lien="$lien" />
        @endforeach
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        @foreach (['recettes' => 'Recettes', 'depenses' => 'Dépenses', 'marge' => 'Marge simplifiée'] as $cle => $libelle)
            <x-chiffre :libelle="$libelle" :valeur="number_format((float) $bilan[$cle], 0, ',', ' ').' Ar'" />
        @endforeach
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <x-graphique class="lg:col-span-2" titre="Recettes et dépenses par mois" type="line" :labels="$finances['labels']" :series="$finances['series']" />
        <x-graphique titre="Répartition des dépenses" type="doughnut" :labels="$depenses['labels']" :series="$depenses['series']" />
        <x-graphique class="lg:col-span-3" titre="Récoltes par mois" type="bar" :labels="$recoltes['labels']" :series="$recoltes['series']" />
    </div>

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
        <x-stocks-critiques :produits="$critiques" />
    </div>
</x-tableau>
