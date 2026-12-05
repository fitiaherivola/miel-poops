<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display font-extrabold text-2xl text-forest">Clients</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <x-flash />

            <form method="POST" action="{{ route('clients.store') }}" class="grid grid-cols-1 gap-4 rounded-xl bg-white p-6 shadow-sm sm:grid-cols-2 lg:grid-cols-5">
                @csrf
                @foreach (['nom' => 'Nom', 'telephone' => 'Téléphone', 'email' => 'E-mail', 'adresse' => 'Adresse'] as $champ => $libelle)
                    <div>
                        <x-input-label :for="$champ" :value="$libelle" />
                        <x-text-input :id="$champ" :name="$champ" class="mt-1 block w-full" :value="old($champ)" />
                        <x-input-error :messages="$errors->get($champ)" class="mt-2" />
                    </div>
                @endforeach
                <div class="self-end"><x-primary-button>Ajouter le client</x-primary-button></div>
            </form>

            <div class="overflow-x-auto rounded-xl bg-white shadow-sm">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Nom</th>
                            <th class="px-4 py-3">Téléphone</th>
                            <th class="px-4 py-3">E-mail</th>
                            <th class="px-4 py-3">Adresse</th>
                            <th class="px-4 py-3 text-right">Ventes</th>
                            <th class="px-4 py-3 text-right">Total acheté</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($clients as $client)
                            <tr>
                                <td class="px-4 py-3">{{ $client->nom }}</td>
                                <td class="px-4 py-3">{{ $client->telephone ?? '—' }}</td>
                                <td class="px-4 py-3">{{ $client->email ?? '—' }}</td>
                                <td class="px-4 py-3">{{ $client->adresse ?? '—' }}</td>
                                <td class="px-4 py-3 text-right">{{ $client->ventes_count }}</td>
                                <td class="px-4 py-3 text-right">{{ number_format((float) $client->ventes_sum_total, 0, ',', ' ') }} Ar</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-6 text-center text-gray-500">Aucun client.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div>{{ $clients->links() }}</div>
        </div>
    </div>
</x-app-layout>
