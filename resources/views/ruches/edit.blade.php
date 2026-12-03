<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Modifier la ruche {{ $ruche->code }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <form method="POST" action="{{ route('ruches.update', $ruche) }}" class="bg-white p-6 shadow-sm sm:rounded-lg">
                @csrf
                @method('PUT')
                <p class="mb-4 text-sm text-gray-600">Rucher : <strong>{{ $ruche->rucher->nom }}</strong></p>
                @include('ruches._form')
                <div class="mt-6 flex items-center gap-3">
                    <x-primary-button>Mettre à jour</x-primary-button>
                    <a class="text-sm text-gray-600 hover:underline" href="{{ route('ruches.show', $ruche) }}">Annuler</a>
                </div>
            </form>

            @can('delete', $ruche)
                <form method="POST" action="{{ route('ruches.destroy', $ruche) }}" class="bg-white p-6 shadow-sm sm:rounded-lg"
                      onsubmit="return confirm('Supprimer définitivement cette ruche ?');">
                    @csrf
                    @method('DELETE')
                    <p class="text-sm text-gray-600 mb-3">La suppression n'est possible que si la ruche n'a jamais hébergé de colonie.</p>
                    <x-danger-button>Supprimer la ruche</x-danger-button>
                </form>
            @endcan
        </div>
    </div>
</x-app-layout>
