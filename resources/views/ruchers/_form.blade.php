@php
    $champ = fn (string $nom, $defaut = null) => old($nom, $rucher->{$nom} instanceof \BackedEnum ? $rucher->{$nom}->value : ($rucher->{$nom} instanceof \Carbon\CarbonInterface ? $rucher->{$nom}->format('Y-m-d') : ($rucher->{$nom} ?? $defaut)));
@endphp

<div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
    <div>
        <x-input-label for="code" value="Code" />
        <x-text-input id="code" name="code" type="text" class="mt-1 block w-full" :value="$champ('code')" required />
        <x-input-error :messages="$errors->get('code')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="nom" value="Nom" />
        <x-text-input id="nom" name="nom" type="text" class="mt-1 block w-full" :value="$champ('nom')" required />
        <x-input-error :messages="$errors->get('nom')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="localisation" value="Localisation" />
        <x-text-input id="localisation" name="localisation" type="text" class="mt-1 block w-full" :value="$champ('localisation')" required />
        <x-input-error :messages="$errors->get('localisation')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="type_site" value="Type de site" />
        <x-text-input id="type_site" name="type_site" type="text" class="mt-1 block w-full" :value="$champ('type_site')" placeholder="forêt, verger, prairie…" />
        <x-input-error :messages="$errors->get('type_site')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="latitude" value="Latitude (facultatif)" />
        <x-text-input id="latitude" name="latitude" type="number" step="any" class="mt-1 block w-full" :value="$champ('latitude')" />
        <x-input-error :messages="$errors->get('latitude')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="longitude" value="Longitude (facultatif)" />
        <x-text-input id="longitude" name="longitude" type="number" step="any" class="mt-1 block w-full" :value="$champ('longitude')" />
        <x-input-error :messages="$errors->get('longitude')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="capacite_max" value="Capacité maximale (ruches)" />
        <x-text-input id="capacite_max" name="capacite_max" type="number" min="1" class="mt-1 block w-full" :value="$champ('capacite_max')" required />
        <x-input-error :messages="$errors->get('capacite_max')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="etat" value="État" />
        <select id="etat" name="etat" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
            @foreach (\App\Enums\EtatRucher::cases() as $etat)
                <option value="{{ $etat->value }}" @selected($champ('etat') === $etat->value)>{{ $etat->label() }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('etat')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="date_installation" value="Date d'installation" />
        <x-text-input id="date_installation" name="date_installation" type="date" class="mt-1 block w-full" :value="$champ('date_installation')" />
        <x-input-error :messages="$errors->get('date_installation')" class="mt-2" />
    </div>

    <div class="sm:col-span-2">
        <x-input-label for="observations" value="Observations" />
        <textarea id="observations" name="observations" rows="3" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ $champ('observations') }}</textarea>
        <x-input-error :messages="$errors->get('observations')" class="mt-2" />
    </div>
</div>
