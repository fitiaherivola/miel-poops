@props(['libelle', 'valeur', 'lien' => null])
<{{ $lien ? 'a' : 'div' }} @if ($lien) href="{{ $lien }}" @endif class="block rounded-xl bg-white p-5 shadow-sm transition hover:shadow-md">
    <p class="text-sm text-gray-500">{{ $libelle }}</p>
    <p class="font-display text-3xl font-extrabold text-forest">{{ $valeur }}</p>
</{{ $lien ? 'a' : 'div' }}>
