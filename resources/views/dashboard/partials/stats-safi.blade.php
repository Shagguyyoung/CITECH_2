<div class="grid grid-cols-2 md:grid-cols-4 gap-2">
    <!-- Retards de paiement -->
    <div class="bg-white rounded-lg shadow-sm p-2 border-l-2 border-yellow-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-[10px] text-gray-500 uppercase tracking-wider">Retards</p>
                <p class="text-base font-bold text-gray-800">{{ number_format($stats['total_retards'] ?? 0) }}</p>
            </div>
            <div class="w-6 h-6 bg-yellow-500/10 rounded-full flex items-center justify-center">
                <svg class="w-3 h-3 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
        <p class="text-[9px] text-gray-400 mt-0.5">auditeurs</p>
    </div>

    <!-- Versements en attente -->
    <div class="bg-white rounded-lg shadow-sm p-2 border-l-2 border-orange-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-[10px] text-gray-500 uppercase tracking-wider">En attente</p>
                <p class="text-base font-bold text-gray-800">{{ number_format($stats['total_versements_attente'] ?? 0) }}</p>
            </div>
            <div class="w-6 h-6 bg-orange-500/10 rounded-full flex items-center justify-center">
                <svg class="w-3 h-3 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
        <p class="text-[9px] text-gray-400 mt-0.5">{{ number_format($stats['montant_total_attente'] ?? 0, 0, ',', ' ') }} F</p>
    </div>

    <!-- Classe critique -->
    <div class="bg-white rounded-lg shadow-sm p-2 border-l-2 border-red-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-[10px] text-gray-500 uppercase tracking-wider">Critique</p>
                <p class="text-xs font-bold text-gray-800 truncate max-w-[80px]" title="{{ $stats['classe_plus_retard'] ?? 'N/A' }}">
                    {{ \Str::limit($stats['classe_plus_retard'] ?? 'N/A', 10) }}
                </p>
            </div>
            <div class="w-6 h-6 bg-red-500/10 rounded-full flex items-center justify-center">
                <svg class="w-3 h-3 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
        </div>
        <p class="text-[9px] text-gray-400 mt-0.5">plus de retards</p>
    </div>

    <!-- Taux de recouvrement -->
    <div class="bg-white rounded-lg shadow-sm p-2 border-l-2 border-green-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-[10px] text-gray-500 uppercase tracking-wider">Recouvrement</p>
                <p class="text-base font-bold text-gray-800">--</p>
            </div>
            <div class="w-6 h-6 bg-green-500/10 rounded-full flex items-center justify-center">
                <svg class="w-3 h-3 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
        </div>
        <p class="text-[9px] text-gray-400 mt-0.5">en dev</p>
    </div>
</div>
