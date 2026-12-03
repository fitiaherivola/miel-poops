@php
    $champ = fn (string $nom, $defaut = null) => old($nom, $produit->{$nom} instanceof \BackedEnum ? $produit->{$nom}->value : ($produit->{$nom} ?? $defaut));
    $classeSelect = 'mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm';
    $edition = $produit->exists;
@endphp

<div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
    <div>
        <x-input-label for="code" value="Code" />
        <x-text-input id="code" name="code" type="text" class="mt-1 block w-full" :value="$champ('code')" required />
        <x-input-error :messages="$errors->get('code')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="nom" value="Nom" />
        <x-text-input id="nom" name="nom" type="text" class="mt-1 block w-full" :value="$champ('nom')" required />
        <x-input-error :messages="$errors->get('nom')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="categorie" value="Catégorie" />
        <select id="categorie" name="categorie" class="{{ $classeSelect }}" required>
            @foreach (\App\Enums\CategorieProduit::cases() as $c)
                <option value="{{ $c->value }}" @selected($champ('categorie') === $c->value)>{{ $c->label() }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('categorie')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="unite" value="Unité" />
        @if ($edition)
            <x-text-input id="unite" type="text" class="mt-1 block w-full bg-gray-100" :value="$produit->unite->label()" disabled />
            <p class="mt-1 text-xs text-gray-500">L'unité ne peut plus changer : des mouvements peuvent y être rattachés.</p>
        @else
            <select id="unite" name="unite" class="{{ $classeSelect }}" required>
                @foreach (\App\Enums\UniteProduit::cases() as $u)
                    <option value="{{ $u->value }}" @selected($champ('unite') === $u->value)>{{ $u->label() }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('unite')" class="mt-2" />
        @endif
    </div>

    <div>
        <x-input-label for="seuil_minimum" value="Seuil d'alerte (stock critique)" />
        <x-text-input id="seuil_minimum" name="seuil_minimum" type="number" step="0.001" min="0" class="mt-1 block w-full" :value="$champ('seuil_minimum', 0)" required />
        <x-input-error :messages="$errors->get('seuil_minimum')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="prix_reference" value="Prix de référence (facultatif)" />
        <x-text-input id="prix_reference" name="prix_reference" type="number" step="0.01" min="0" class="mt-1 block w-full" :value="$champ('prix_reference')" />
        <x-input-error :messages="$errors->get('prix_reference')" class="mt-2" />
    </div>

    @unless ($edition)
        <div>
            <x-input-label for="quantite_initiale" value="Quantité initiale en stock" />
            <x-text-input id="quantite_initiale" name="quantite_initiale" type="number" step="0.001" min="0" class="mt-1 block w-full" :value="old('quantite_initiale', 0)" required />
            <x-input-error :messages="$errors->get('quantite_initiale')" class="mt-2" />
        </div>
    @endunless
</div>
