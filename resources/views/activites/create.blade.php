@php $classe = 'mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm'; @endphp
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Nouvelle activité</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <x-flash />

            <form method="POST" action="{{ route('activites.store') }}" class="bg-white p-6 shadow-sm sm:rounded-lg">
                @csrf
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <x-input-label for="type" value="Type d'activité" />
                        <select id="type" name="type" class="{{ $classe }}" required>
                            @foreach (\App\Enums\TypeActivite::cases() as $t)
                                <option value="{{ $t->value }}" @selected(old('type') === $t->value)>{{ $t->label() }}{{ $t->estDeProduction() ? ' (campagne obligatoire)' : '' }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('type')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="date_activite" value="Date" />
                        <x-text-input id="date_activite" name="date_activite" type="date" class="mt-1 block w-full" :value="old('date_activite', now()->toDateString())" required />
                        <x-input-error :messages="$errors->get('date_activite')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="campagne_id" value="Campagne" />
                        <select id="campagne_id" name="campagne_id" class="{{ $classe }}">
                            <option value="">Aucune</option>
                            @foreach ($campagnes as $c)
                                <option value="{{ $c->id }}" @selected((int) old('campagne_id', $campagneId) === $c->id)>{{ $c->code }} – {{ $c->nom }} ({{ $c->statut->label() }})</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('campagne_id')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="rucher_id" value="Rucher" />
                        <select id="rucher_id" name="rucher_id" class="{{ $classe }}">
                            <option value="">Déduit de la ruche ou de la campagne</option>
                            @foreach ($ruchers as $r)
                                <option value="{{ $r->id }}" @selected((int) old('rucher_id') === $r->id)>{{ $r->nom }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('rucher_id')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="ruche_id" value="Ruche" />
                        <select id="ruche_id" name="ruche_id" class="{{ $classe }}">
                            <option value="">Aucune</option>
                            @foreach ($ruches as $r)
                                <option value="{{ $r->id }}" @selected((int) old('ruche_id') === $r->id)>{{ $r->code }} – {{ $r->rucher?->nom }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('ruche_id')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="cout" value="Coût en Ar (facultatif, crée une dépense)" />
                        <x-text-input id="cout" name="cout" type="number" step="0.01" min="0" class="mt-1 block w-full" :value="old('cout')" />
                        <x-input-error :messages="$errors->get('cout')" class="mt-2" />
                    </div>
                    <div class="sm:col-span-2">
                        <x-input-label for="etat_constate" value="État constaté" />
                        <x-text-input id="etat_constate" name="etat_constate" type="text" class="mt-1 block w-full" :value="old('etat_constate')" />
                        <x-input-error :messages="$errors->get('etat_constate')" class="mt-2" />
                    </div>
                    <div class="sm:col-span-2">
                        <x-input-label for="description" value="Description" />
                        <textarea id="description" name="description" rows="3" class="{{ $classe }}">{{ old('description') }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>
                </div>

                <fieldset class="mt-6">
                    <legend class="font-semibold text-gray-800">Intrants consommés (facultatif)</legend>
                    <x-input-error :messages="collect($errors->get('intrants.*'))->flatten()->all()" class="mt-2" />
                    @for ($i = 0; $i < max(3, count(old('intrants', []))); $i++)
                        <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-3">
                            <select name="intrants[{{ $i }}][produit_id]" aria-label="Produit {{ $i + 1 }}" class="sm:col-span-2 border-gray-300 rounded-md shadow-sm">
                                <option value="">— Produit —</option>
                                @foreach ($produits as $p)
                                    <option value="{{ $p->id }}" @selected((int) old("intrants.$i.produit_id") === $p->id)>{{ $p->nom }} (disponible : {{ $p->quantite_disponible }} {{ $p->unite->label() }})</option>
                                @endforeach
                            </select>
                            <x-text-input name="intrants[{{ $i }}][quantite]" type="number" step="0.001" min="0" placeholder="Quantité" aria-label="Quantité {{ $i + 1 }}" :value="old('intrants.'.$i.'.quantite')" />
                        </div>
                    @endfor
                </fieldset>

                <div class="mt-6 flex items-center gap-3">
                    <x-primary-button>Enregistrer</x-primary-button>
                    <a class="text-sm text-gray-600 hover:underline" href="{{ route('activites.index') }}">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
