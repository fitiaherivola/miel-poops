<x-tableau titre="Mon travail de terrain">
    <div class="flex flex-wrap gap-3">
        <a href="{{ route('activites.create') }}"><x-primary-button type="button">Saisir une activité</x-primary-button></a>
        <a href="{{ route('recoltes.index') }}"><x-secondary-button>Saisir une récolte</x-secondary-button></a>
    </div>

    <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
        @foreach ($chiffres as [$libelle, $valeur, $lien])
            <x-chiffre :libelle="$libelle" :valeur="$valeur" :lien="$lien" />
        @endforeach
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <x-graphique class="lg:col-span-2" titre="Mes activités par mois" type="line" :labels="$evolution['labels']" :series="$evolution['series']" />
        <x-graphique titre="Par type d'activité" type="doughnut" :labels="$types['labels']" :series="$types['series']" />
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <section class="rounded-xl bg-white p-5 shadow-sm">
            <h3 class="font-display font-bold text-forest">Mes dernières activités</h3>
            <ul class="mt-3 divide-y divide-gray-100 text-sm">
                @forelse ($activites as $activite)
                    <li class="flex justify-between gap-3 py-2">
                        <a class="font-medium hover:underline" href="{{ route('activites.show', $activite) }}">{{ $activite->type->label() }}</a>
                        <span class="text-gray-500">{{ $activite->rucher?->nom ?? '—' }} · {{ $activite->date_activite->format('d/m/Y') }}</span>
                    </li>
                @empty
                    <li class="py-2 text-gray-500">Aucune activité pour le moment.</li>
                @endforelse
            </ul>
        </section>
        <x-stocks-critiques :produits="$critiques" />
    </div>
</x-tableau>
