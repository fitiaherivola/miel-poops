@php $classe = 'mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm'; @endphp
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Nouvelle campagne</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <x-flash />

            <form method="POST" action="{{ route('campagnes.store') }}" class="bg-white p-6 shadow-sm sm:rounded-lg">
                @csrf
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <x-input-label for="code" value="Code" />
                        <x-text-input id="code" name="code" type="text" class="mt-1 block w-full" :value="old('code')" required />
                        <x-input-error :messages="$errors->get('code')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="nom" value="Nom" />
                        <x-text-input id="nom" name="nom" type="text" class="mt-1 block w-full" :value="old('nom')" required />
                        <x-input-error :messages="$errors->get('nom')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="rucher_id" value="Rucher" />
                        <select id="rucher_id" name="rucher_id" class="{{ $classe }}" required>
                            @foreach ($ruchers as $r)
                                <option value="{{ $r->id }}" @selected((int) old('rucher_id') === $r->id)>{{ $r->nom }} ({{ $r->code }})</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('rucher_id')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="type_production" value="Type de production" />
                        <select id="type_production" name="type_production" class="{{ $classe }}" required>
                            @foreach (\App\Enums\TypeProduction::cases() as $p)
                                <option value="{{ $p->value }}" @selected(old('type_production') === $p->value)>{{ $p->label() }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('type_production')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="date_debut" value="Date de début" />
                        <x-text-input id="date_debut" name="date_debut" type="date" class="mt-1 block w-full" :value="old('date_debut')" required />
                        <x-input-error :messages="$errors->get('date_debut')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="date_fin_prevue" value="Date de fin prévue" />
                        <x-text-input id="date_fin_prevue" name="date_fin_prevue" type="date" class="mt-1 block w-full" :value="old('date_fin_prevue')" required />
                        <x-input-error :messages="$errors->get('date_fin_prevue')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="statut" value="Statut initial" />
                        <select id="statut" name="statut" class="{{ $classe }}" required>
                            <option value="prevue" @selected(old('statut') === 'prevue')>Prévue</option>
                            <option value="en_cours" @selected(old('statut') === 'en_cours')>En cours</option>
                        </select>
                        <x-input-error :messages="$errors->get('statut')" class="mt-2" />
                    </div>
                    <div class="sm:col-span-2">
                        <x-input-label for="observations" value="Observations" />
                        <textarea id="observations" name="observations" rows="3" class="{{ $classe }}">{{ old('observations') }}</textarea>
                        <x-input-error :messages="$errors->get('observations')" class="mt-2" />
                    </div>
                </div>
                <div class="mt-6 flex items-center gap-3">
                    <x-primary-button>Enregistrer</x-primary-button>
                    <a class="text-sm text-gray-600 hover:underline" href="{{ route('campagnes.index') }}">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
