<div class="grid grid-cols-2 md:grid-cols-4 gap-2">
    <!-- Total préinscrits -->
    <div class="bg-white rounded-lg shadow-sm p-2 border-l-2 border-[#b31c79]">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-[10px] text-gray-500 uppercase tracking-wider">Préinscrits</p>
                <p class="text-base font-bold text-gray-800">{{ number_format($stats['total_preinscrits'] ?? 0) }}</p>
            </div>
            <div class="w-6 h-6 bg-[#b31c79]/10 rounded-full flex items-center justify-center">
                <svg class="w-3 h-3 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857"/>
                </svg>
            </div>
        </div>
        <p class="text-[9px] text-gray-400 mt-0.5">{{ $stats['total_classes'] ?? 0 }} classes</p>
    </div>

    <!-- Moyenne -->
    <div class="bg-white rounded-lg shadow-sm p-2 border-l-2 border-blue-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-[10px] text-gray-500 uppercase tracking-wider">Moyenne</p>
                <p class="text-base font-bold text-gray-800">{{ number_format($stats['moyenne_par_classe'] ?? 0, 1) }}</p>
            </div>
            <div class="w-6 h-6 bg-blue-500/10 rounded-full flex items-center justify-center">
                <svg class="w-3 h-3 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6"/>
                </svg>
            </div>
        </div>
        <p class="text-[9px] text-gray-400 mt-0.5">par classe</p>
    </div>

    <!-- Classe active -->
    <div class="bg-white rounded-lg shadow-sm p-2 border-l-2 border-green-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-[10px] text-gray-500 uppercase tracking-wider">Top classe</p>
                <p class="text-xs font-bold text-gray-800 truncate max-w-[80px]" title="{{ $stats['classe_max'] ?? 'N/A' }}">
                    {{ \Str::limit($stats['classe_max'] ?? 'N/A', 10) }}
                </p>
            </div>
            <div class="w-6 h-6 bg-green-500/10 rounded-full flex items-center justify-center">
                <svg class="w-3 h-3 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8"/>
                </svg>
            </div>
        </div>
        <p class="text-[9px] text-gray-400 mt-0.5">{{ number_format($stats['max_inscrits'] ?? 0) }} inscrits</p>
    </div>

    <!-- Conversion (en développement) -->
    <div class="bg-white rounded-lg shadow-sm p-2 border-l-2 border-purple-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-[10px] text-gray-500 uppercase tracking-wider">Conversion</p>
                <p class="text-base font-bold text-gray-800">--</p>
            </div>
            <div class="w-6 h-6 bg-purple-500/10 rounded-full flex items-center justify-center">
                <svg class="w-3 h-3 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2"/>
                </svg>
            </div>
        </div>
        <p class="text-[9px] text-gray-400 mt-0.5">en dev</p>
    </div>
</div>
