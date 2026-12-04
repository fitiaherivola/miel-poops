@props(['produits'])
<section {{ $attributes->merge(['class' => 'rounded-xl bg-white p-5 shadow-sm']) }}>
    <h3 class="font-display font-bold text-forest">Stocks critiques</h3>
    <ul class="mt-3 divide-y divide-gray-100 text-sm">
        @forelse ($produits as $produit)
            <li class="flex justify-between gap-3 py-2">
                <a class="font-medium hover:underline" href="{{ route('produits.show', $produit) }}">{{ $produit->nom }}</a>
                <span class="rounded-full bg-red-50 px-3 text-red-700">{{ (float) $produit->quantite_disponible }} / {{ (float) $produit->seuil_minimum }} {{ $produit->unite->label() }}</span>
            </li>
        @empty
            <li class="py-2 text-gray-500">Tous les stocks sont au-dessus de leur seuil.</li>
        @endforelse
    </ul>
</section>
