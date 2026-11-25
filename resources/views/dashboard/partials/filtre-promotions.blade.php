{{--
    Filtre de classes groupées par promotion (promotions ouvertes en premier)

    Paramètres :
      $param  : nom du paramètre d'URL (classe_id, classe_id_rac, classe_id_safi)
      $accent : classes Tailwind du bouton actif (ex: 'bg-[#b31c79] border-[#b31c79]')
--}}
@php
    $classeActive = request($param);
    $accent = $accent ?? 'bg-[#b31c79] border-[#b31c79]';
@endphp

<div class="space-y-2 max-h-72 overflow-y-auto pr-1">

    {{-- Toutes les classes --}}
    <a href="{{ request()->fullUrlWithQuery([$param => null, 'page' => null]) }}"
       class="inline-block px-3 py-1.5 rounded-full text-xs font-semibold border transition
              {{ !$classeActive ? $accent . ' text-white' : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50' }}">
        Toutes les classes
    </a>

    @foreach($promotionsGroupes as $groupe)
        @php
            $promo = $groupe['promotion'];
            $contientActive = $groupe['classes']->contains('id', (int) $classeActive);
        @endphp

        {{-- Bandeau --}}
        @php
            $bandeauClasses = $promo->is_open
                ? 'bg-purple-50 border-[#b31c79] text-purple-900'
                : 'bg-gray-50 border-gray-300 text-gray-600';
        @endphp

        @php
    $classesOuvertes = $groupe['classes']->filter(fn($c) => $c->is_open);
    $classesFermees  = $groupe['classes']->reject(fn($c) => $c->is_open);
@endphp

<div class="flex items-center justify-between rounded-lg px-3 py-2 border-l-4 {{ $bandeauClasses }}">
    <div class="flex items-center gap-2 text-sm font-bold">
        <span class="text-purple-600">✧</span>
        <span>{{ $promo->nom }}</span>
    </div>
    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-purple-600 text-white">Ouverte</span>
</div>

<div class="flex flex-wrap gap-2 pl-2 pb-1">
    @foreach($classesOuvertes as $c)
        @php $active = $classeActive == $c->id; @endphp
        <a href="{{ request()->fullUrlWithQuery([$param => $c->id, 'page' => null]) }}"
           class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold border transition
                  {{ $active ? $accent . ' text-white' : 'bg-white text-purple-800 border-purple-300 hover:bg-purple-50' }}">
            <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
            {{ $c->nom }}
        </a>
    @endforeach
</div>

@if($classesFermees->isNotEmpty())
    <details {{ $classesFermees->contains('id', (int) $classeActive) ? 'open' : '' }} class="pl-2">
        <summary class="text-xs text-gray-500 cursor-pointer">
            Classes fermées de {{ $promo->nom }} ({{ $classesFermees->count() }})
        </summary>
        <div class="flex flex-wrap gap-2 pt-1.5">
            @foreach($classesFermees as $c)
                @php $active = $classeActive == $c->id; @endphp
                <a href="{{ request()->fullUrlWithQuery([$param => $c->id, 'page' => null]) }}"
                   class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold border transition
                          {{ $active ? $accent . ' text-white' : 'bg-white text-gray-500 border-gray-300 hover:bg-gray-50' }}">
                    <span class="w-1.5 h-1.5 rounded-full bg-red-400"></span>
                    {{ $c->nom }}
                </a>
            @endforeach
        </div>
    </details>
@endif
    @endforeach
</div>