<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $activite->type->label() }} <span class="text-gray-400 text-base">{{ $activite->date_activite->format('d/m/Y') }}</span>
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-flash />

            <div class="bg-white p-6 shadow-sm sm:rounded-lg grid grid-cols-1 gap-4 sm:grid-cols-3 text-sm">
                <div><span class="text-gray-500">Rucher</span><br>{{ $activite->rucher?->nom ?? '—' }}</div>
                <div><span class="text-gray-500">Ruche</span><br>{{ $activite->ruche?->code ?? '—' }}</div>
                <div>
                    <span class="text-gray-500">Campagne</span><br>
                    @if ($activite->campagne)
                        <a class="text-indigo-600 hover:underline" href="{{ route('campagnes.show', $activite->campagne) }}">{{ $activite->campagne->nom }}</a>
                    @else
                        —
                    @endif
                </div>
                <div><span class="text-gray-500">Auteur</span><br>{{ $activite->user?->name ?? '—' }}</div>
                <div><span class="text-gray-500">Coût</span><br>{{ $activite->cout !== null ? number_format((float) $activite->cout, 2, ',', ' ').' Ar' : '—' }}</div>
                <div><span class="text-gray-500">État constaté</span><br>{{ $activite->etat_constate ?? '—' }}</div>
                <div class="sm:col-span-3"><span class="text-gray-500">Description</span><br>{{ $activite->description ?? '—' }}</div>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg text-sm">
                <h3 class="font-semibold text-gray-800 mb-3">Intrants consommés</h3>
                <ul class="space-y-1">
                    @forelse ($activite->mouvements as $mouvement)
                        <li>{{ $mouvement->produit?->nom ?? 'Produit supprimé' }} : {{ $mouvement->quantite }} {{ $mouvement->produit?->unite->label() }}</li>
                    @empty
                        <li class="text-gray-500">Aucun intrant consommé.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>
