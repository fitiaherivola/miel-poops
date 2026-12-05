@php
    $ar = fn ($v) => number_format((float) $v, 0, ',', ' ').' Ar';
    $nombre = fn ($v) => rtrim(rtrim(number_format((float) $v, 2, ',', ' '), '0'), ',');
    $mois = ['janv.', 'févr.', 'mars', 'avr.', 'mai', 'juin', 'juil.', 'août', 'sept.', 'oct.', 'nov.', 'déc.'];
@endphp
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="font-display font-extrabold text-2xl text-forest">Rapport annuel {{ $annee }}</h2>
            <form method="GET" class="flex items-center gap-2">
                <select name="annee" aria-label="Année" class="border-gray-300 rounded-md shadow-sm" onchange="this.form.submit()">
                    @foreach (range((int) today()->year, (int) today()->year - 4) as $a)
                        <option value="{{ $a }}" @selected($a === $annee)>{{ $a }}</option>
                    @endforeach
                </select>
                <a href="{{ route('rapports.export', ['annee' => $annee]) }}"><x-secondary-button>Exporter (CSV)</x-secondary-button></a>
            </form>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <x-chiffre libelle="Chiffre d'affaires" :valeur="$ar($bilan['ca'])" />
                <x-chiffre libelle="Évolution sur la même période" :valeur="$bilan['evolution'] === null ? '—' : ($bilan['evolution'] > 0 ? '+' : '').$nombre($bilan['evolution']).' %'" />
                <x-chiffre libelle="Résultat (recettes − dépenses)" :valeur="$ar($bilan['resultat'])" />
                <x-chiffre libelle="Taux de marge" :valeur="$bilan['taux_marge'] === null ? '—' : $nombre($bilan['taux_marge']).' %'" />
            </div>

            <p class="text-sm text-gray-600">
                Même période {{ $annee - 1 }} : <strong>{{ $ar($bilan['ca_precedent']) }}</strong>.
                @if ($bilan['projection'] !== null)
                    Projection indicative sur l'année au rythme actuel : <strong>{{ $ar($bilan['projection']) }}</strong>.
                @endif
                @if ($classements['panier_moyen'] !== null)
                    Panier moyen : <strong>{{ $ar($classements['panier_moyen']) }}</strong>.
                @endif
            </p>

            <x-graphique titre="Chiffre d'affaires mois par mois" type="bar" :labels="$mois" :series="[
                ['nom' => (string) $annee, 'valeurs' => $bilan['ca_mensuel']],
                ['nom' => (string) ($annee - 1), 'valeurs' => $bilan['ca_mensuel_precedent']],
            ]" />

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                @foreach (['produits' => 'Meilleurs produits', 'clients' => 'Meilleurs clients'] as $cle => $titre)
                    <section class="rounded-xl bg-white p-5 shadow-sm">
                        <h3 class="font-display font-bold text-forest">{{ $titre }}</h3>
                        <p class="text-xs text-gray-500">D'après les ventes saisies dans « Ventes ».</p>
                        <ul class="mt-3 space-y-3 text-sm">
                            @forelse ($classements[$cle] as $nom => $ligne)
                                <li>
                                    <div class="flex justify-between gap-3"><span>{{ $nom }}</span><span class="font-semibold">{{ $ar($ligne['montant']) }} · {{ $nombre($ligne['part']) }} %</span></div>
                                    <div class="mt-1 h-2 rounded-full bg-lichen"><div class="h-2 rounded-full bg-miel" style="width: {{ $ligne['part'] }}%"></div></div>
                                </li>
                            @empty
                                <li class="text-gray-500">Aucune vente cette année.</li>
                            @endforelse
                        </ul>
                    </section>
                @endforeach
            </div>

            <section class="overflow-x-auto rounded-xl bg-white shadow-sm">
                <h3 class="px-5 pt-4 font-display font-bold text-forest">Rentabilité par campagne</h3>
                <p class="px-5 text-xs text-gray-500">Valeur estimée = quantité récoltée × prix de référence du produit. Chiffres sur toute la durée de la campagne.</p>
                <table class="mt-2 min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr><th class="px-4 py-3">Campagne</th><th class="px-4 py-3 text-right">Récolté (kg)</th><th class="px-4 py-3 text-right">Dépenses</th><th class="px-4 py-3 text-right">Coût au kg</th><th class="px-4 py-3 text-right">Valeur estimée</th><th class="px-4 py-3 text-right">Marge estimée</th></tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($campagnes as $l)
                            <tr>
                                <td class="px-4 py-3"><a class="hover:underline" href="{{ route('campagnes.show', $l['campagne']) }}">{{ $l['campagne']->nom }}</a></td>
                                <td class="px-4 py-3 text-right">{{ $nombre($l['kilos']) }}</td>
                                <td class="px-4 py-3 text-right">{{ $ar($l['depenses']) }}</td>
                                <td class="px-4 py-3 text-right">{{ $l['cout_au_kilo'] === null ? '—' : $ar($l['cout_au_kilo']) }}</td>
                                <td class="px-4 py-3 text-right">{{ $l['valeur'] === null ? '—' : $ar($l['valeur']) }}</td>
                                <td class="px-4 py-3 text-right font-semibold {{ $l['marge'] !== null && $l['marge'] < 0 ? 'text-red-600' : '' }}">{{ $l['marge'] === null ? '—' : $ar($l['marge']) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-6 text-center text-gray-500">Aucune campagne sur cette année.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </section>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                <section class="rounded-xl bg-white p-5 shadow-sm">
                    <h3 class="font-display font-bold text-forest">Rendement par rucher</h3>
                    <p class="text-xs text-gray-500">Kilos récoltés dans l'année par colonie active aujourd'hui.</p>
                    <ul class="mt-3 divide-y divide-gray-100 text-sm">
                        @forelse ($rendements as $r)
                            <li class="flex justify-between gap-3 py-2">
                                <span>{{ $r['rucher'] }}</span>
                                <span>{{ $nombre($r['kilos']) }} kg · {{ $r['colonies'] }} colonies · <strong>{{ $r['par_colonie'] === null ? '—' : $nombre($r['par_colonie']).' kg/colonie' }}</strong></span>
                            </li>
                        @empty
                            <li class="py-2 text-gray-500">Aucun rucher.</li>
                        @endforelse
                    </ul>
                </section>

                <section class="rounded-xl bg-white p-5 shadow-sm">
                    <h3 class="font-display font-bold text-forest">Autonomie des stocks</h3>
                    <p class="text-xs text-gray-500">Situation d'aujourd'hui, d'après les sorties des 90 derniers jours.</p>
                    <ul class="mt-3 divide-y divide-gray-100 text-sm">
                        @forelse ($autonomie as $a)
                            <li class="flex justify-between gap-3 py-2">
                                <a class="hover:underline" href="{{ route('produits.show', $a['produit']) }}">{{ $a['produit']->nom }}</a>
                                <span class="{{ $a['jours'] <= 30 ? 'text-red-600 font-semibold' : '' }}">{{ $a['jours'] }} jours (rupture vers le {{ $a['rupture']->format('d/m/Y') }})</span>
                            </li>
                        @empty
                            <li class="py-2 text-gray-500">Pas assez de sorties pour estimer.</li>
                        @endforelse
                    </ul>
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
