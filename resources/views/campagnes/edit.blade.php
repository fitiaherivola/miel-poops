<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Modifier {{ $campagne->nom }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('campagnes.update', $campagne) }}" class="bg-white p-6 shadow-sm sm:rounded-lg space-y-6">
                @csrf
                @method('PUT')
                <div>
                    <x-input-label for="nom" value="Nom" />
                    <x-text-input id="nom" name="nom" type="text" class="mt-1 block w-full" :value="old('nom', $campagne->nom)" required />
                    <x-input-error :messages="$errors->get('nom')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="date_fin_prevue" value="Date de fin prévue" />
                    <x-text-input id="date_fin_prevue" name="date_fin_prevue" type="date" class="mt-1 block w-full" :value="old('date_fin_prevue', $campagne->date_fin_prevue->toDateString())" required />
                    <x-input-error :messages="$errors->get('date_fin_prevue')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="observations" value="Observations" />
                    <textarea id="observations" name="observations" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ old('observations', $campagne->observations) }}</textarea>
                    <x-input-error :messages="$errors->get('observations')" class="mt-2" />
                </div>
                <div class="flex items-center gap-3">
                    <x-primary-button>Enregistrer</x-primary-button>
                    <a class="text-sm text-gray-600 hover:underline" href="{{ route('campagnes.show', $campagne) }}">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
