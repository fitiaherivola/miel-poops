{{-- Historique des mouvements du produit (immuables) --}}
<div class="bg-white shadow-sm sm:rounded-lg overflow-x-auto">
    <h3 class="px-4 py-3 font-semibold text-gray-800 border-b border-gray-100">Historique des mouvements</h3>
    <table class="min-w-full divide-y divide-gray-200 text-sm">
        <thead class="bg-gray-50 text-left text-gray-600">
            <tr>
                <th class="px-4 py-3">Date</th>
                <th class="px-4 py-3">Type</th>
                <th class="px-4 py-3">Origine</th>
                <th class="px-4 py-3 text-right">Quantité</th>
                <th class="px-4 py-3 text-right">Avant → après</th>
                <th class="px-4 py-3">Par</th>
                <th class="px-4 py-3">Motif</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse ($mouvements as $m)
                <tr>
                    <td class="px-4 py-3">{{ $m->date_mouvement->format('d/m/Y H:i') }}</td>
                    <td class="px-4 py-3">{{ $m->type->label() }}</td>
                    <td class="px-4 py-3">{{ $m->origine->label() }}</td>
                    <td class="px-4 py-3 text-right">{{ $m->quantite }}</td>
                    <td class="px-4 py-3 text-right">{{ $m->quantite_avant }} → {{ $m->quantite_apres }}</td>
                    <td class="px-4 py-3">{{ $m->user?->name ?? '—' }}</td>
                    <td class="px-4 py-3">{{ $m->motif ?? '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">Aucun mouvement.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div>{{ $mouvements->links() }}</div>
