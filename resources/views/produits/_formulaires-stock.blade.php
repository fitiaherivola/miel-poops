@php $classe = 'mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm'; @endphp

<div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
    {{-- Entrée --}}
    <form method="POST" action="{{ route('produits.entrees.store', $produit) }}" class="bg-white p-6 shadow-sm sm:rounded-lg space-y-4">
        @csrf
        <h3 class="font-semibold text-gray-800">Entrée en stock</h3>
        <div>
            <x-input-label for="entree_quantite" value="Quantité ({{ $produit->unite->label() }})" />
            <x-text-input id="entree_quantite" name="quantite" type="number" step="0.001" min="0.001" class="mt-1 block w-full" required />
            @if (old('origine') === 'achat' || old('origine') === 'retour') <x-input-error :messages="$errors->get('quantite')" class="mt-2" /> @endif
        </div>
        <div>
            <x-input-label for="entree_origine" value="Origine" />
            <select id="entree_origine" name="origine" class="{{ $classe }}" required>
                <option value="achat">Achat</option>
                <option value="retour">Retour</option>
            </select>
        </div>
        <x-primary-button>Enregistrer l'entrée</x-primary-button>
    </form>

    {{-- Sortie --}}
    <form method="POST" action="{{ route('produits.sorties.store', $produit) }}" class="bg-white p-6 shadow-sm sm:rounded-lg space-y-4">
        @csrf
        <h3 class="font-semibold text-gray-800">Sortie de stock</h3>
        <div>
            <x-input-label for="sortie_quantite" value="Quantité ({{ $produit->unite->label() }})" />
            <x-text-input id="sortie_quantite" name="quantite" type="number" step="0.001" min="0.001" class="mt-1 block w-full" required />
            @if (old('origine') === 'don' || old('origine') === 'perte') <x-input-error :messages="$errors->get('quantite')" class="mt-2" /> @endif
        </div>
        <div>
            <x-input-label for="sortie_origine" value="Origine" />
            <select id="sortie_origine" name="origine" class="{{ $classe }}" required>
                <option value="perte">Perte</option>
                <option value="don">Don</option>
            </select>
        </div>
        <p class="text-xs text-gray-500">Les ventes passeront par le module Ventes.</p>
        <x-primary-button>Enregistrer la sortie</x-primary-button>
    </form>

    {{-- Ajustement --}}
    <form method="POST" action="{{ route('produits.ajustements.store', $produit) }}" class="bg-white p-6 shadow-sm sm:rounded-lg space-y-4">
        @csrf
        <h3 class="font-semibold text-gray-800">Ajustement d'inventaire</h3>
        <div>
            <x-input-label for="nouvelle_quantite" value="Quantité réelle constatée" />
            <x-text-input id="nouvelle_quantite" name="nouvelle_quantite" type="number" step="0.001" min="0" class="mt-1 block w-full" required />
            <x-input-error :messages="$errors->get('nouvelle_quantite')" class="mt-2" />
        </div>
        <div>
            <x-input-label for="motif" value="Motif (obligatoire)" />
            <x-text-input id="motif" name="motif" type="text" class="mt-1 block w-full" required />
            <x-input-error :messages="$errors->get('motif')" class="mt-2" />
        </div>
        <x-primary-button>Ajuster le stock</x-primary-button>
    </form>
</div>
