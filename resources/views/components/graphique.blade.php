@props(['titre', 'type', 'labels', 'series'])
@php $total = collect($series)->sum(fn ($s) => array_sum($s['valeurs'])); @endphp
<section {{ $attributes->merge(['class' => 'rounded-xl bg-white p-5 shadow-sm']) }}>
    <h3 class="font-display font-bold text-forest">{{ $titre }}</h3>
    @if ($total > 0)
        <div class="relative mt-3 h-64">
            <canvas role="img" aria-label="{{ $titre }}" data-graphique="{{ json_encode(compact('type', 'labels', 'series')) }}"></canvas>
        </div>
    @else
        <p class="mt-3 text-sm text-gray-500">Pas encore de données.</p>
    @endif
</section>
