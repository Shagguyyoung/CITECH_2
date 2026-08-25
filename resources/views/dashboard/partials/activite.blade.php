{{-- resources/views/dashboard/partials/activite.blade.php --}}

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

    {{-- En-tête avec gradient et actions rapides --}}
    <div class="bg-gradient-to-r from-[#b31c79] to-[#8e1562] px-6 py-4">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div class="flex items-center space-x-3">
                <div class="bg-white/20 backdrop-blur-sm p-2 rounded-xl">
                    <i class="fas fa-history text-white text-xl"></i>
                </div>
                <div>
                    <h2 class="text-white font-bold text-lg">Journal d'activités</h2>
                    <p class="text-white/80 text-xs mt-0.5">Suivi en temps réel des actions utilisateurs</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <div class="bg-white/20 backdrop-blur-sm rounded-lg px-3 py-1.5">
                    <span class="text-white text-xs font-medium">
                        <i class="fas fa-chart-line mr-1"></i>
                        {{ $activities->total() }} activités
                    </span>
                </div>
                <button onclick="window.location.reload()" class="bg-white/20 hover:bg-white/30 backdrop-blur-sm text-white px-3 py-1.5 rounded-lg transition text-xs font-medium">
                    <i class="fas fa-sync-alt mr-1"></i>
                    Actualiser
                </button>
            </div>
        </div>
    </div>

    {{-- Filtres avancés --}}
    <div class="px-6 py-4 bg-gray-50/50 border-b border-gray-100">
        <form method="GET" action="{{ route('Accueil') }}" class="space-y-3">
            <input type="hidden" name="ecole" value="{{ $ecoleId }}">
            <input type="hidden" name="interval" value="{{ $interval }}">

            {{-- Ligne de filtres principaux --}}
            <div class="flex flex-col md:flex-row gap-3">
                {{-- Recherche --}}
                <div class="flex-1 relative">
                    <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                    <input type="text"
                           name="search_activity"
                           value="{{ request('search_activity') }}"
                           placeholder="Rechercher par utilisateur, action ou description..."
                           class="w-full pl-9 pr-3 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:border-[#b31c79] focus:ring-2 focus:ring-[#b31c79]/20 transition">
                </div>

                {{-- Filtre action --}}
                <div class="relative">
                    <i class="fas fa-tag absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                    <select name="action_activity" class="pl-9 pr-8 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:border-[#b31c79] focus:ring-2 focus:ring-[#b31c79]/20 appearance-none bg-white">
                        <option value="">Toutes actions</option>
                        <option value="create" {{ request('action_activity') == 'create' ? 'selected' : '' }}>📝 Création</option>
                        <option value="update" {{ request('action_activity') == 'update' ? 'selected' : '' }}>✏️ Modification</option>
                        <option value="delete" {{ request('action_activity') == 'delete' ? 'selected' : '' }}>🗑️ Suppression</option>
                    </select>
                    <i class="fas fa-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                </div>

                {{-- Filtre rôle --}}
                <div class="relative">
                    <i class="fas fa-user-tag absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                    <select name="role_activity" class="pl-9 pr-8 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:border-[#b31c79] focus:ring-2 focus:ring-[#b31c79]/20 appearance-none bg-white">
                        <option value="">Tous les rôles</option>
                        <option value="RAC" {{ request('role_activity') == 'RAC' ? 'selected' : '' }}>👑 RAC</option>
                        <option value="SAFI" {{ request('role_activity') == 'SAFI' ? 'selected' : '' }}>💰 SAFI</option>
                        <option value="SDI" {{ request('role_activity') == 'SDI' ? 'selected' : '' }}>💻 SDI</option>
                    </select>
                    <i class="fas fa-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                </div>

                {{-- Boutons d'action --}}
                <div class="flex gap-2">
                    <button type="submit" class="bg-[#b31c79] hover:bg-[#8e1562] text-white px-4 py-2 rounded-xl transition text-sm font-medium flex items-center gap-2">
                        <i class="fas fa-filter text-xs"></i>
                        Appliquer
                    </button>

                    @if(request('search_activity') || request('action_activity') || request('role_activity'))
                        <a href="{{ route('Accueil', ['ecole' => $ecoleId, 'interval' => $interval]) }}"
                           class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-xl transition text-sm font-medium flex items-center gap-2">
                            <i class="fas fa-times text-xs"></i>
                            Réinitialiser
                        </a>
                    @endif
                </div>
            </div>

            {{-- Filtres supplémentaires (date rapide) --}}
            <div class="flex flex-wrap gap-2 pt-2">
                <span class="text-xs text-gray-500 mr-2 flex items-center">
                    <i class="far fa-calendar-alt mr-1"></i> Période :
                </span>
                <a href="{{ route('Accueil', array_merge(request()->except('interval'), ['interval' => 'today', 'ecole' => $ecoleId])) }}"
                   class="text-xs px-3 py-1 rounded-lg transition {{ $interval == 'today' ? 'bg-[#b31c79] text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    Aujourd'hui
                </a>
                <a href="{{ route('Accueil', array_merge(request()->except('interval'), ['interval' => 'week', 'ecole' => $ecoleId])) }}"
                   class="text-xs px-3 py-1 rounded-lg transition {{ $interval == 'week' ? 'bg-[#b31c79] text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    Cette semaine
                </a>
                <a href="{{ route('Accueil', array_merge(request()->except('interval'), ['interval' => 'month', 'ecole' => $ecoleId])) }}"
                   class="text-xs px-3 py-1 rounded-lg transition {{ $interval == 'month' ? 'bg-[#b31c79] text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    Ce mois
                </a>
                <a href="{{ route('Accueil', array_merge(request()->except('interval'), ['interval' => 'all', 'ecole' => $ecoleId])) }}"
                   class="text-xs px-3 py-1 rounded-lg transition {{ $interval == 'all' ? 'bg-[#b31c79] text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    Toutes
                </a>
            </div>
        </form>
    </div>

    {{-- Tableau des activités avec design amélioré --}}
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-6 py-3 text-left">
                        <span class="text-xs font-semibold text-gray-600 uppercase tracking-wider">Date & Heure</span>
                    </th>
                    <th class="px-6 py-3 text-left">
                        <span class="text-xs font-semibold text-gray-600 uppercase tracking-wider">Utilisateur</span>
                    </th>
                    <th class="px-6 py-3 text-left">
                        <span class="text-xs font-semibold text-gray-600 uppercase tracking-wider">Rôle</span>
                    </th>
                    <th class="px-6 py-3 text-left">
                        <span class="text-xs font-semibold text-gray-600 uppercase tracking-wider">Action</span>
                    </th>
                    <th class="px-6 py-3 text-left">
                        <span class="text-xs font-semibold text-gray-600 uppercase tracking-wider">Description</span>
                    </th>
                    <th class="px-6 py-3 text-left">
                        <span class="text-xs font-semibold text-gray-600 uppercase tracking-wider">Informations techniques</span>
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($activities as $activity)
                <tr class="hover:bg-gray-50/50 transition group">
                    {{-- Date/Heure --}}
                    <td class="px-6 py-3">
                        <div class="flex flex-col">
                            <span class="text-sm font-medium text-gray-900">{{ $activity->created_at->format('d/m/Y') }}</span>
                            <span class="text-xs text-gray-500">{{ $activity->created_at->format('H:i:s') }}</span>
                        </div>
                    </td>

                    {{-- Utilisateur --}}
                    <td class="px-6 py-3">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 bg-gradient-to-br from-[#b31c79]/10 to-[#b31c79]/5 rounded-full flex items-center justify-center">
                                <i class="fas fa-user text-[#b31c79] text-xs"></i>
                            </div>
                            <span class="text-sm font-medium text-gray-900">{{ $activity->user_name ?? 'Utilisateur inconnu' }}</span>
                        </div>
                    </td>

                    {{-- Rôle --}}
                    <td class="px-6 py-3">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium
                            @if($activity->role == 'SDI') bg-red-50 text-red-700 border border-red-100
                            @elseif($activity->role == 'RAC') bg-blue-50 text-blue-700 border border-blue-100
                            @elseif($activity->role == 'SAFI') bg-green-50 text-green-700 border border-green-100
                            @else bg-gray-50 text-gray-600 border border-gray-100 @endif">
                            <i class="fas
                                @if($activity->role == 'SDI') fa-code
                                @elseif($activity->role == 'RAC') fa-crown
                                @elseif($activity->role == 'SAFI') fa-chart-line
                                @else fa-user @endif
                                mr-1 text-xs"></i>
                            {{ $activity->role ?? 'N/A' }}
                        </span>
                    </td>

                    {{-- Action avec icônes --}}
                    <td class="px-6 py-3">
                        @if($activity->action == 'create')
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-100">
                                <i class="fas fa-plus-circle mr-1 text-xs"></i>
                                Création
                            </span>
                        @elseif($activity->action == 'update')
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-amber-50 text-amber-700 border border-amber-100">
                                <i class="fas fa-edit mr-1 text-xs"></i>
                                Modification
                            </span>
                        @elseif($activity->action == 'delete')
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-rose-50 text-rose-700 border border-rose-100">
                                <i class="fas fa-trash-alt mr-1 text-xs"></i>
                                Suppression
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-gray-50 text-gray-600 border border-gray-100">
                                <i class="fas fa-info-circle mr-1 text-xs"></i>
                                {{ $activity->action }}
                            </span>
                        @endif
                    </td>

                    {{-- Description --}}
                    <td class="px-6 py-3 max-w-md">
                        <p class="text-sm text-gray-700 line-clamp-2" title="{{ $activity->description }}">
                            {{ $activity->description ?? 'Aucune description disponible' }}
                        </p>
                    </td>

                    {{-- Infos techniques --}}
                    <td class="px-6 py-3">
                        <div class="flex flex-col gap-1">
                            <div class="flex items-center gap-1 text-xs text-gray-500">
                                <i class="fas fa-network-wired text-[10px]"></i>
                                <span>{{ $activity->ip_address ?? '0.0.0.0' }}</span>
                            </div>
                            @if($activity->location)
                            <div class="flex items-center gap-1 text-xs text-gray-500">
                                <i class="fas fa-map-marker-alt text-[10px]"></i>
                                <span>{{ $activity->location }}</span>
                            </div>
                            @endif
                            @if($activity->device)
                            <div class="flex items-center gap-1 text-xs text-gray-500">
                                <i class="fas fa-mobile-alt text-[10px]"></i>
                                <span>{{ $activity->device }}</span>
                            </div>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center">
                        <div class="flex flex-col items-center justify-center">
                            <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mb-3">
                                <i class="fas fa-inbox text-gray-300 text-2xl"></i>
                            </div>
                            <p class="text-gray-500 font-medium">Aucune activité trouvée</p>
                            <p class="text-gray-400 text-sm mt-1">Essayez de modifier vos filtres de recherche</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination améliorée --}}
    @if($activities->hasPages())
    <div class="px-6 py-4 bg-gray-50/50 border-t border-gray-100">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="text-sm text-gray-600">
                <i class="fas fa-chart-simple mr-1 text-xs"></i>
                Affichage de <span class="font-semibold text-gray-900">{{ $activities->firstItem() }}</span> à
                <span class="font-semibold text-gray-900">{{ $activities->lastItem() }}</span> sur
                <span class="font-semibold text-gray-900">{{ $activities->total() }}</span> activités
            </div>

            <div class="flex gap-1">
                {{-- Précédent --}}
                @if($activities->onFirstPage())
                    <span class="px-3 py-1.5 text-sm text-gray-400 bg-gray-100 rounded-lg cursor-not-allowed">
                        <i class="fas fa-chevron-left mr-1 text-xs"></i>
                        Précédent
                    </span>
                @else
                    <a href="{{ $activities->previousPageUrl() }}"
                       class="px-3 py-1.5 text-sm text-gray-700 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 hover:border-[#b31c79] transition flex items-center gap-1">
                        <i class="fas fa-chevron-left text-xs"></i>
                        Précédent
                    </a>
                @endif

                {{-- Pages --}}
                <div class="hidden md:flex gap-1">
                    @foreach($activities->getUrlRange(max(1, $activities->currentPage() - 2), min($activities->lastPage(), $activities->currentPage() + 2)) as $page => $url)
                        @if($page == $activities->currentPage())
                            <span class="px-3 py-1.5 text-sm text-white bg-[#b31c79] rounded-lg font-medium">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}"
                               class="px-3 py-1.5 text-sm text-gray-700 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 hover:border-[#b31c79] transition">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach
                </div>

                {{-- Suivant --}}
                @if($activities->hasMorePages())
                    <a href="{{ $activities->nextPageUrl() }}"
                       class="px-3 py-1.5 text-sm text-gray-700 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 hover:border-[#b31c79] transition flex items-center gap-1">
                        Suivant
                        <i class="fas fa-chevron-right text-xs"></i>
                    </a>
                @else
                    <span class="px-3 py-1.5 text-sm text-gray-400 bg-gray-100 rounded-lg cursor-not-allowed flex items-center gap-1">
                        Suivant
                        <i class="fas fa-chevron-right text-xs"></i>
                    </span>
                @endif
            </div>
        </div>
    </div>
    @endif
</div>

{{-- Styles additionnels --}}
<style>
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .group:hover .group-hover\:opacity-100 {
        opacity: 1;
    }

    .transition {
        transition: all 0.2s ease;
    }
</style>
