<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display font-extrabold text-2xl text-forest">Mon équipe</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <x-flash />

            <form method="POST" action="{{ route('equipe.store') }}" class="grid grid-cols-1 gap-4 rounded-xl bg-white p-6 shadow-sm sm:grid-cols-2 lg:grid-cols-4">
                @csrf
                @foreach (['name' => ['Nom', 'text'], 'email' => ['Adresse e-mail', 'email'], 'password' => ['Mot de passe provisoire', 'password']] as $champ => [$libelle, $type])
                    <div>
                        <x-input-label :for="$champ" :value="$libelle" />
                        <x-text-input :id="$champ" :name="$champ" :type="$type" class="mt-1 block w-full" :value="$type === 'password' ? '' : old($champ)" autocomplete="new-password" required />
                        <x-input-error :messages="$errors->get($champ)" class="mt-2" />
                    </div>
                @endforeach
                <div class="self-end"><x-primary-button>Ajouter l'agent</x-primary-button></div>
            </form>

            <div class="overflow-x-auto rounded-xl bg-white shadow-sm">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr><th class="px-4 py-3">Nom</th><th class="px-4 py-3">E-mail</th><th class="px-4 py-3">Rôle</th><th class="px-4 py-3">État</th><th class="px-4 py-3"></th></tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($membres as $membre)
                            <tr>
                                <td class="px-4 py-3">{{ $membre->name }}</td>
                                <td class="px-4 py-3">{{ $membre->email }}</td>
                                <td class="px-4 py-3">{{ $membre->role->label() }}</td>
                                <td class="px-4 py-3">{{ $membre->actif ? 'Actif' : 'Désactivé' }}</td>
                                <td class="px-4 py-3 text-right">
                                    @if ($membre->isAgent())
                                        <form method="POST" action="{{ route('equipe.basculer', $membre) }}">
                                            @csrf @method('PATCH')
                                            <button class="text-indigo-600 hover:underline">{{ $membre->actif ? 'Désactiver' : 'Réactiver' }}</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
