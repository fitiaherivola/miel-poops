@php
    $nonLues = Auth::user()->unreadNotifications()->count();
    $recentes = Auth::user()->notifications()->limit(5)->get();
@endphp
<x-dropdown align="right" width="w-72" contentClasses="py-0 bg-white overflow-hidden">
    <x-slot name="trigger">
        <button type="button" aria-label="Notifications : {{ $nonLues }} non lue(s)"
                class="relative rounded-full p-2 text-gray-200 hover:bg-forest-2 hover:text-white focus:outline-none focus:ring-2 focus:ring-miel">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M18 9a6 6 0 1 0-12 0c0 6-2.5 7.5-2.5 7.5h17S18 15 18 9ZM10 20a2.2 2.2 0 0 0 4 0"/>
            </svg>
            @if ($nonLues)
                <span class="absolute -top-0.5 -right-0.5 min-w-5 rounded-full bg-red-600 px-1 text-center text-xs font-bold leading-5 text-white">{{ $nonLues > 9 ? '9+' : $nonLues }}</span>
            @endif
        </button>
    </x-slot>

    <x-slot name="content">
        <p class="bg-lichen px-4 py-2 font-display font-bold text-forest">Notifications</p>
        <ul class="divide-y divide-gray-100">
            @forelse ($recentes as $notification)
                <li>
                    <a href="{{ route('notifications.ouvrir', $notification->id) }}" class="flex gap-2 px-4 py-3 text-sm hover:bg-miel-pale">
                        <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full {{ $notification->read_at ? 'bg-gray-300' : 'bg-miel' }}"></span>
                        <span>
                            <span class="block {{ $notification->read_at ? 'text-gray-500' : 'font-semibold text-gray-900' }}">{{ $notification->data['message'] }}</span>
                            <span class="text-xs text-gray-400">{{ $notification->created_at->locale('fr')->diffForHumans() }}</span>
                        </span>
                    </a>
                </li>
            @empty
                <li class="px-4 py-6 text-center text-sm text-gray-500">Aucune notification.</li>
            @endforelse
        </ul>
        <a href="{{ route('notifications.index') }}" class="block border-t px-4 py-2 text-center text-sm font-semibold text-forest hover:bg-lichen">Voir toutes les alertes</a>
    </x-slot>
</x-dropdown>
