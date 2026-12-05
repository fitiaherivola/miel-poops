<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <p class="mb-4 text-sm text-gray-600">Créez votre exploitation : vous en serez le responsable.</p>

        <div>
            <x-input-label for="exploitation_nom" value="Nom de l'exploitation" />
            <x-text-input id="exploitation_nom" class="block mt-1 w-full" type="text" name="exploitation_nom" :value="old('exploitation_nom')" required autofocus />
            <x-input-error :messages="$errors->get('exploitation_nom')" class="mt-2" />
        </div>
        <div class="mt-4">
            <x-input-label for="localisation" value="Localisation" />
            <x-text-input id="localisation" class="block mt-1 w-full" type="text" name="localisation" :value="old('localisation')" required />
            <x-input-error :messages="$errors->get('localisation')" class="mt-2" />
        </div>
        <div class="mt-4 mb-4">
            <x-input-label for="type" value="Type d'apiculture" />
            <select id="type" name="type" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                @foreach (\App\Enums\TypeExploitation::cases() as $t)
                    <option value="{{ $t->value }}" @selected(old('type') === $t->value)>{{ $t->label() }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('type')" class="mt-2" />
        </div>

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Nom')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Adresse e-mail')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Mot de passe')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirmer le mot de passe')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                {{ __('Déjà inscrit ?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Créer le compte') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
