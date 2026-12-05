<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <h2 class="font-display font-extrabold text-2xl text-forest">Alertes</h2>
            <form method="POST" action="{{ route('notifications.lire') }}">
                @csrf @method('PATCH')
                <x-secondary-button type="submit">Tout marquer comme lu</x-secondary-button>
            </form>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            <x-flash />

            <ul class="divide-y divide-gray-100 rounded-xl bg-white shadow-sm text-sm">
                @forelse ($notifications as $notification)
                    <li class="flex flex-wrap justify-between gap-2 px-5 py-3 {{ $notification->read_at ? 'text-gray-500' : 'font-semibold' }}">
                        <a class="hover:underline" href="{{ route('notifications.ouvrir', $notification->id) }}">{{ $notification->data['message'] }}</a>
                        <span class="text-gray-400 font-normal">{{ $notification->created_at->format('d/m/Y H:i') }}</span>
                    </li>
                @empty
                    <li class="px-5 py-6 text-center text-gray-500">Aucune alerte.</li>
                @endforelse
            </ul>

            {{ $notifications->links() }}
        </div>
    </div>
</x-app-layout>
