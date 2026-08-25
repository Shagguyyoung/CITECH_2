<table class="min-w-full text-[9px]">
    <thead class="bg-gray-100">
        <tr>
            <th class="px-3 py-1.5 text-left font-bold text-gray-700">ID</th>
            <th class="px-3 py-1.5 text-left font-bold text-gray-700">Auditeur</th>
            <th class="px-3 py-1.5 text-left font-bold text-gray-700">Date</th>
            <th class="px-3 py-1.5 text-left font-bold text-gray-700">Type</th>
            <th class="px-3 py-1.5 text-left font-bold text-gray-700">Montant</th>
            <th class="px-3 py-1.5 text-left font-bold text-gray-700">Détails</th>
            <th class="px-3 py-1.5 text-left font-bold text-gray-700">Statut</th>
            <th class="px-3 py-1.5 text-left font-bold text-gray-700">Actions</th>
        </tr>
    </thead>
    <tbody class="divide-y divide-gray-100">
        @forelse($versements as $versement)
            <tr class="hover:bg-gray-50">
                <td class="px-3 py-1.5 text-gray-700">#{{ $versement->id }}</td>
                <td class="px-3 py-1.5">
                    <div class="flex items-center gap-2">
                        <div class="w-5 h-5 rounded-full bg-[#b31c79] flex items-center justify-center text-white text-[8px] font-bold shadow-sm">
                            {{ substr($versement->auditeur->prenoms ?? 'A', 0, 1) }}{{ substr($versement->auditeur->nom ?? 'U', 0, 1) }}
                        </div>
                        <div>
                            <div class="text-[9px] font-bold text-[#b31c79]">{{ $versement->auditeur->Matricule ?? '' }}</div>
                            <div class="text-[8px] text-gray-600">{{ substr($versement->auditeur->prenoms ?? '', 0, 8) }} {{ substr($versement->auditeur->nom ?? '', 0, 8) }}</div>
                        </div>
                    </div>
                </td>
                <td class="px-3 py-1.5 text-[8px] text-gray-700">{{ $versement->created_at->format('d/m/y H:i') }}</td>
                <td class="px-3 py-1.5">
                    <span class="px-2 py-1 rounded-full text-[8px] font-medium
                        {{ $versement->type_paiement == 'mobile_money' ? 'bg-blue-100 text-blue-700' : 'bg-purple-100 text-purple-700' }}">
                        {{ $versement->type_paiement == 'mobile_money' ? 'Mobile Money' : 'Virement' }}
                    </span>
                </td>
                <td class="px-3 py-1.5 text-[9px] font-bold text-gray-800">{{ number_format($versement->montant, 0, ',', ' ') }} FCFA</td>
                <td class="px-3 py-1.5">
                    <div class="text-[8px] space-y-1">

                        @if($versement->type_paiement == 'mobile_money')
                            <div><span class="font-semibold text-gray-700">Op:</span> <span class="text-gray-600">{{ ucfirst($versement->operateur) }}</span></div>
                            <div><span class="font-semibold text-gray-700">Tél:</span> <span class="text-gray-600">{{ $versement->telephone }}</span></div>
                            <div><span class="font-semibold text-gray-700">Réf:</span> <span class="text-gray-600">{{ $versement->reference_transaction }}</span></div>
                            @if($versement->recu_path)
                                <a href="{{ asset('recus_versements/' . basename($versement->recu_path)) }}" target="_blank"
                                   class="text-[#b31c79] hover:text-[#9c1863] hover:underline text-[8px] flex items-center gap-1 mt-1 font-medium">
                                    <i class="fas fa-file-pdf"></i> Voir le reçu
                                </a>
                            @endif

                        @elseif($versement->type_paiement == 'virement')
                            <div><span class="font-semibold text-gray-700">Bordereau:</span> <span class="text-gray-600">{{ $versement->bordereau }}</span></div>
                            @if($versement->recu_path)
                                <a href="{{ asset('recus_versements/' . basename($versement->recu_path)) }}" target="_blank"
                                   class="text-[#b31c79] hover:text-[#9c1863] hover:underline text-[8px] flex items-center gap-1 mt-1 font-medium">
                                    <i class="fas fa-file-pdf"></i> Voir le reçu
                                </a>
                            @endif
                        @endif

                    </div>
                </td>
                <td class="px-3 py-1.5">
                    <span class="px-2 py-1 rounded-full text-[8px] font-medium
                        {{ $versement->statut == 'en_attente' ? 'bg-yellow-100 text-yellow-700' : ($versement->statut == 'valide' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700') }}">
                        {{ $versement->statut == 'en_attente' ? 'En attente' : ($versement->statut == 'valide' ? 'Validé' : 'Refusé') }}
                    </span>
                </td>
                <td class="px-3 py-1.5">
                    @if($versement->statut == 'en_attente')
                        @permission('versements.edit')
                            <div class="flex gap-1">
                                <form method="POST" action="{{ route('versement.valider', $versement->id) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="px-2 py-1 bg-green-600 hover:bg-green-700 text-white rounded text-[8px] font-medium shadow-sm">
                                        ✓ Valider
                                    </button>
                                </form>
                                <button onclick="openRefuseModal({{ $versement->id }})" class="px-2 py-1 bg-red-600 hover:bg-red-700 text-white rounded text-[8px] font-medium shadow-sm">
                                    ✗ Refuser
                                </button>
                            </div>
                        @else
                            <span class="text-gray-400 text-[8px]">—</span>
                        @endpermission
                    @else
                        @if($versement->remarques)
                            <button onclick="showRemarques('{{ addslashes($versement->remarques) }}')" class="text-[#b31c79] hover:text-[#9c1863] hover:underline text-[8px] font-medium">
                                Voir remarque
                            </button>
                        @endif
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8" class="px-4 py-6 text-center text-gray-500 text-[9px]">
                    <i class="fas fa-credit-card text-2xl mb-2 opacity-30"></i>
                    <p>Aucun versement trouvé</p>
                </td>
            </tr>
        @endforelse
    </tbody>
</table>