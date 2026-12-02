<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Modifier le rucher {{ $rucher->code }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <form method="POST" action="{{ route('ruchers.update', $rucher) }}" class="bg-white p-6 shadow-sm sm:rounded-lg">
                @csrf
                @method('PUT')
                @include('ruchers._form')
                <div class="mt-6 flex items-center gap-3">
                    <x-primary-button>Mettre à jour</x-primary-button>
                    <a class="text-sm text-gray-600 hover:underline" href="{{ route('ruchers.show', $rucher) }}">Annuler</a>
                </div>
            </form>

            @can('delete', $rucher)
                <form method="POST" action="{{ route('ruchers.destroy', $rucher) }}" class="bg-white p-6 shadow-sm sm:rounded-lg"
                      onsubmit="return confirm('Supprimer définitivement ce rucher ?');">
                    @csrf
                    @method('DELETE')
                    <p class="text-sm text-gray-600 mb-3">La suppression n'est possible que si le rucher ne contient aucune ruche.</p>
                    <x-danger-button>Supprimer le rucher</x-danger-button>
                </form>
            @endcan
        </div>
    </div>
</x-app-layout>
