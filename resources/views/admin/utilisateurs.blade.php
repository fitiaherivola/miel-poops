@php $classe = 'mt-1 block w-full border-gray-300 rounded-md shadow-sm'; @endphp
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-display font-extrabold text-2xl text-forest">Utilisateurs</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <x-flash />

            <form method="POST" action="{{ route('admin.utilisateurs.store') }}" class="grid grid-cols-1 gap-4 rounded-xl bg-white p-6 shadow-sm sm:grid-cols-2 lg:grid-cols-3">
                @csrf
                <div>
                    <x-input-label for="name" value="Nom" />
                    <x-text-input id="name" name="name" class="mt-1 block w-full" :value="old('name')" required />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="email" value="Adresse e-mail" />
                    <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email')" required />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="password" value="Mot de passe" />
                    <x-text-input id="password" name="password" type="password" class="mt-1 block w-full" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="role" value="Rôle" />
                    <select id="role" name="role" class="{{ $classe }}">
                        @foreach (\App\Enums\Role::cases() as $r)
                            <option value="{{ $r->value }}" @selected(old('role', 'agent') === $r->value)>{{ $r->label() }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('role')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="exploitation_id" value="Exploitation" />
                    <select id="exploitation_id" name="exploitation_id" class="{{ $classe }}">
                        <option value="">Aucune (administrateur)</option>
                        @foreach ($exploitations as $e)
                            <option value="{{ $e->id }}" @selected((int) old('exploitation_id') === $e->id)>{{ $e->nom }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('exploitation_id')" class="mt-2" />
                </div>
                <div class="self-end"><x-primary-button>Créer le compte</x-primary-button></div>
            </form>

            <div class="overflow-x-auto rounded-xl bg-white shadow-sm">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Nom</th>
                            <th class="px-4 py-3">E-mail</th>
                            <th class="px-4 py-3">Rôle</th>
                            <th class="px-4 py-3">Exploitation</th>
                            <th class="px-4 py-3">État</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($utilisateurs as $u)
                            <tr>
                                <td class="px-4 py-3">{{ $u->name }}</td>
                                <td class="px-4 py-3">{{ $u->email }}</td>
                                <td class="px-4 py-3">{{ $u->role->label() }}</td>
                                <td class="px-4 py-3">{{ $u->exploitation?->nom ?? '—' }}</td>
                                <td class="px-4 py-3">{{ $u->actif ? 'Actif' : 'Désactivé' }}</td>
                                <td class="px-4 py-3 text-right">
                                    @unless ($u->is(Auth::user()))
                                        <form method="POST" action="{{ route('admin.utilisateurs.basculer', $u) }}">
                                            @csrf @method('PATCH')
                                            <button class="text-indigo-600 hover:underline">{{ $u->actif ? 'Désactiver' : 'Réactiver' }}</button>
                                        </form>
                                    @endunless
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div>{{ $utilisateurs->links() }}</div>
        </div>
    </div>
</x-app-layout>
