<x-tableau titre="Administration de la plateforme">
    <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
        <x-chiffre libelle="Exploitations" :valeur="$exploitations->count()" :lien="route('admin.utilisateurs.index')" />
        <x-chiffre libelle="Comptes" :valeur="$total" :lien="route('admin.utilisateurs.index')" />
        <x-chiffre libelle="Comptes actifs" :valeur="$actifs" />
        <x-chiffre libelle="Sans exploitation" :valeur="$sansExploitation" />
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <x-graphique titre="Comptes par rôle" type="doughnut" :labels="$parRole['labels']" :series="$parRole['series']" />
        <x-graphique class="lg:col-span-2" titre="Comptes par exploitation" type="bar" :labels="$parExploitation['labels']" :series="$parExploitation['series']" />
    </div>
</x-tableau>
