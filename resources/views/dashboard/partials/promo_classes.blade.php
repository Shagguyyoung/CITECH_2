<div class="flex flex-wrap gap-2">
    @forelse($promo->classes->sortBy('nom') as $classe)
        @php $ouverte = $promo->is_open && $classe->is_open; @endphp
        <button type="button"
            class="toggle-classe inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-semibold border transition
                {{ $ouverte ? 'bg-green-50 text-green-700 border-green-300' : 'bg-red-50 text-red-700 border-red-300' }}
                {{ !$promo->is_open ? 'opacity-50 cursor-not-allowed' : '' }}"
            data-id="{{ $classe->id }}"
            {{ !$promo->is_open ? 'disabled' : '' }}
            title="{{ !$promo->is_open ? 'Ouvrez d\'abord la promotion' : 'Cliquer pour ouvrir/fermer' }}">
            <span class="classe-dot w-2 h-2 rounded-full {{ $ouverte ? 'bg-green-500' : 'bg-red-500' }}"></span>
            <span>{{ $classe->nom }}</span>
            <span class="classe-label font-normal">{{ $ouverte ? 'Ouverte' : 'Fermée' }}</span>
        </button>
    @empty
        <span class="text-xs text-gray-500">Aucune classe pour cette promotion</span>
    @endforelse
    <div class="classe-message w-full text-xs font-medium"></div>
</div>