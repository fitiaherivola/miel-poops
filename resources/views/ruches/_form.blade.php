@php
    $champ = fn (string $nom) => old($nom, $ruche->{$nom} instanceof \BackedEnum
        ? $ruche->{$nom}->value
        : ($ruche->{$nom} instanceof \Carbon\CarbonInterface ? $ruche->{$nom}->format('Y-m-d') : $ruche->{$nom}));
    $classeSelect = 'mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm';
@endphp

<div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
    @if (isset($ruchers))
        <div class="sm:col-span-2">
            <x-input-label for="rucher_id" value="Rucher" />
            <select id="rucher_id" name="rucher_id" class="{{ $classeSelect }}" required>
                <option value="">— Choisir un rucher —</option>
                @foreach ($ruchers as $rucher)
                    <option value="{{ $rucher->id }}" @selected((string) $champ('rucher_id') === (string) $rucher->id)>{{ $rucher->code }} — {{ $rucher->nom }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('rucher_id')" class="mt-2" />
        </div>
    @endif

    <div>
        <x-input-label for="code" value="Code" />
        <x-text-input id="code" name="code" type="text" class="mt-1 block w-full" :value="$champ('code')" required />
        <x-input-error :messages="$errors->get('code')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="nom" value="Nom ou numéro (facultatif)" />
        <x-text-input id="nom" name="nom" type="text" class="mt-1 block w-full" :value="$champ('nom')" />
        <x-input-error :messages="$errors->get('nom')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="type" value="Type de ruche" />
        <select id="type" name="type" class="{{ $classeSelect }}" required>
            @foreach (\App\Enums\TypeRuche::cases() as $type)
                <option value="{{ $type->value }}" @selected($champ('type') === $type->value)>{{ $type->label() }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('type')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="statut" value="Statut" />
        <select id="statut" name="statut" class="{{ $classeSelect }}" required>
            @foreach (\App\Enums\StatutRuche::cases() as $statut)
                <option value="{{ $statut->value }}" @selected($champ('statut') === $statut->value)>{{ $statut->label() }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('statut')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="date_installation" value="Date d'installation" />
        <x-text-input id="date_installation" name="date_installation" type="date" class="mt-1 block w-full" :value="$champ('date_installation')" />
        <x-input-error :messages="$errors->get('date_installation')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="etat_general" value="État général" />
        <x-text-input id="etat_general" name="etat_general" type="text" class="mt-1 block w-full" :value="$champ('etat_general')" placeholder="bon, à réparer…" />
        <x-input-error :messages="$errors->get('etat_general')" class="mt-2" />
    </div>

    <div class="sm:col-span-2">
        <x-input-label for="observations" value="Observations" />
        <textarea id="observations" name="observations" rows="3" class="{{ $classeSelect }}">{{ $champ('observations') }}</textarea>
        <x-input-error :messages="$errors->get('observations')" class="mt-2" />
    </div>
</div>
