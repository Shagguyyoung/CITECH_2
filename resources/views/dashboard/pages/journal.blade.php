@extends('dashboard.layouts.dashboard')

@section('title', 'Journal')

@section('content')

{{-- Statistiques des connexions --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
    {{-- Carte 1: Utilisateurs connectés --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden cursor-pointer hover:shadow-md transition" onclick="openConnectedUsersModal()">
        <div class="p-4 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-user-check text-green-600 text-lg"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-500 font-medium">Utilisateurs connectés</p>
                    <p class="text-2xl font-bold text-gray-800" id="connectedUsersCount">{{ count($connectedUsers) }}</p>
                </div>
            </div>
            <div class="text-gray-400">
                <i class="fas fa-chevron-right text-sm"></i>
            </div>
        </div>
        <div class="bg-green-50 px-4 py-2 border-t border-green-100">
            <span class="text-xs text-green-600">
                <i class="fas fa-users mr-1"></i> Cliquez pour voir les détails
            </span>
        </div>
    </div>

    {{-- Carte 2: Connexions multiples --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden cursor-pointer hover:shadow-md transition" onclick="openMultipleConnectionsModal()">
        <div class="p-4 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-amber-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-copy text-amber-600 text-lg"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-500 font-medium">Connexions multiples</p>
                    <p class="text-2xl font-bold text-gray-800" id="multipleConnectionsCount">{{ count($multipleConnections) }}</p>
                    <p class="text-xs text-gray-400">Utilisateurs avec +1 session</p>
                </div>
            </div>
            <div class="text-gray-400">
                <i class="fas fa-chevron-right text-sm"></i>
            </div>
        </div>
        <div class="bg-amber-50 px-4 py-2 border-t border-amber-100">
            <span class="text-xs text-amber-600">
                <i class="fas fa-exclamation-triangle mr-1"></i> Cliquez pour voir les détails
            </span>
        </div>
    </div>
</div>

{{-- Journal des activités --}}
@include('dashboard.partials.activite')

{{-- MODAL: Utilisateurs connectés --}}
<div id="connectedUsersModal" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-xl max-w-2xl w-full max-h-[80vh] overflow-hidden">
        <div class="bg-gradient-to-r from-[#b31c79] to-[#8e1562] px-6 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-2">
                <i class="fas fa-user-check text-white text-xl"></i>
                <h3 class="text-white font-bold text-lg">Utilisateurs connectés</h3>
                <span class="bg-white/20 text-white text-xs px-2 py-1 rounded-full ml-2" id="modalConnectedCount">{{ count($connectedUsers) }}</span>
            </div>
            <button onclick="closeConnectedUsersModal()" class="text-white hover:bg-white/20 rounded-lg p-1 transition">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <div class="overflow-y-auto max-h-[60vh]">
            <table class="w-full">
                <thead class="bg-gray-50 sticky top-0">
                    <tr class="text-xs font-semibold text-gray-600 uppercase">
                        <th class="px-4 py-3 text-left">Utilisateur</th>
                        <th class="px-4 py-3 text-left">Email</th>
                        <th class="px-4 py-3 text-left">IP</th>
                        <th class="px-4 py-3 text-left">Dernière activité</th>
                        <th class="px-4 py-3 text-center">Action</th>
                    </tr>
                </thead>
                <tbody id="connectedUsersTableBody">
                    @forelse($connectedUsers as $user)
                    <tr class="hover:bg-gray-50 transition" data-user-id="{{ $user->id }}">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 bg-gradient-to-br from-[#b31c79]/10 to-[#b31c79]/5 rounded-full flex items-center justify-center">
                                    <i class="fas fa-user text-[#b31c79] text-xs"></i>
                                </div>
                                <span class="text-sm font-medium text-gray-900">{{ $user->nom }} {{ $user->prenom }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $user->email }}</td>
                        <td class="px-4 py-3 text-sm text-gray-500 font-mono">{{ $user->ip_address ?? 'N/A' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-500 last-activity">
                            {{ \Carbon\Carbon::createFromTimestamp($user->last_activity)->diffForHumans() }}
                        </td>
                        <td class="px-4 py-3 text-center">
                            <button onclick="forceLogout({{ $user->id }}, '{{ $user->nom }} {{ $user->prenom }}')"
                                    class="bg-red-50 hover:bg-red-100 text-red-600 px-3 py-1 rounded-lg text-xs font-medium transition flex items-center gap-1 mx-auto">
                                <i class="fas fa-sign-out-alt text-xs"></i>
                                Déconnecter
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr id="noConnectedUsersRow">
                        <td colspan="5" class="px-4 py-8 text-center">
                            <div class="flex flex-col items-center">
                                <i class="fas fa-user-slash text-gray-300 text-3xl mb-2"></i>
                                <p class="text-gray-500 text-sm">Aucun utilisateur connecté</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end">
            <button onclick="closeConnectedUsersModal()" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg transition text-sm font-medium">
                Fermer
            </button>
        </div>
    </div>
</div>

{{-- MODAL: Connexions multiples --}}
<div id="multipleConnectionsModal" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-xl max-w-2xl w-full max-h-[80vh] overflow-hidden">
        <div class="bg-gradient-to-r from-amber-500 to-amber-600 px-6 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-2">
                <i class="fas fa-copy text-white text-xl"></i>
                <h3 class="text-white font-bold text-lg">Connexions multiples</h3>
                <span class="bg-white/20 text-white text-xs px-2 py-1 rounded-full ml-2" id="modalMultipleCount">{{ count($multipleConnections) }}</span>
            </div>
            <button onclick="closeMultipleConnectionsModal()" class="text-white hover:bg-white/20 rounded-lg p-1 transition">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <div class="overflow-y-auto max-h-[60vh]">
            <table class="w-full">
                <thead class="bg-gray-50 sticky top-0">
                    <tr class="text-xs font-semibold text-gray-600 uppercase">
                        <th class="px-4 py-3 text-left">Utilisateur</th>
                        <th class="px-4 py-3 text-left">Email</th>
                        <th class="px-4 py-3 text-center">Sessions actives</th>
                        <th class="px-4 py-3 text-center">Action</th>
                    </tr>
                </thead>
                <tbody id="multipleConnectionsTableBody">
                    @forelse($multipleConnections as $user)
                    <tr class="hover:bg-gray-50 transition" data-user-id="{{ $user->id }}">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 bg-amber-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-user text-amber-600 text-xs"></i>
                                </div>
                                <span class="text-sm font-medium text-gray-900">{{ $user->nom }} {{ $user->prenom }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $user->email }}</td>
                        <td class="px-4 py-3 text-center">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-700">
                                <i class="fas fa-window-restart mr-1"></i>
                                {{ $user->session_count }} sessions
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <button onclick="forceLogout({{ $user->id }}, '{{ $user->nom }} {{ $user->prenom }}')"
                                    class="bg-red-50 hover:bg-red-100 text-red-600 px-3 py-1 rounded-lg text-xs font-medium transition flex items-center gap-1 mx-auto">
                                <i class="fas fa-power-off text-xs"></i>
                                Tout déconnecter
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr id="noMultipleConnectionsRow">
                        <td colspan="4" class="px-4 py-8 text-center">
                            <div class="flex flex-col items-center">
                                <i class="fas fa-check-circle text-gray-300 text-3xl mb-2"></i>
                                <p class="text-gray-500 text-sm">Aucune connexion multiple détectée</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end">
            <button onclick="closeMultipleConnectionsModal()" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg transition text-sm font-medium">
                Fermer
            </button>
        </div>
    </div>
</div>

{{-- JavaScript pour les modals, mise à jour en temps réel et déconnexion --}}
<script>
    // Variables pour stocker les intervalles
    let refreshInterval = null;
    let isModalConnectedOpen = false;
    let isModalMultipleOpen = false;

    // Fonction pour obtenir le token CSRF
    function getCsrfToken() {
        return document.querySelector('meta[name="csrf-token"]').content;
    }

    // Effet flash sur une carte
    function flashCard(cardElement) {
        if (!cardElement) return;
        const originalBg = cardElement.style.backgroundColor;
        cardElement.style.transition = 'background-color 0.3s';
        cardElement.style.backgroundColor = '#f0f9ff';
        setTimeout(() => {
            cardElement.style.backgroundColor = '';
        }, 300);
    }

    // Mettre à jour les statistiques en temps réel
    async function updateStats() {
        try {
            const response = await fetch('/admin/dashboard-stats', {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                credentials: 'same-origin'
            });

            if (!response.ok) throw new Error('Erreur réseau');

            const data = await response.json();

            // Mettre à jour les compteurs principaux
            const connectedCountEl = document.getElementById('connectedUsersCount');
            const multipleCountEl = document.getElementById('multipleConnectionsCount');

            if (connectedCountEl && connectedCountEl.textContent != data.connected_users_count) {
                connectedCountEl.textContent = data.connected_users_count;
                flashCard(connectedCountEl.closest('.bg-white'));
            }

            if (multipleCountEl && multipleCountEl.textContent != data.multiple_connections_count) {
                multipleCountEl.textContent = data.multiple_connections_count;
                flashCard(multipleCountEl.closest('.bg-white'));
            }

            // Mettre à jour les modals si elles sont ouvertes
            if (isModalConnectedOpen) {
                await refreshConnectedUsersModal();
            }

            if (isModalMultipleOpen) {
                await refreshMultipleConnectionsModal();
            }

        } catch (error) {
            console.error('Erreur mise à jour stats:', error);
        }
    }

    // Rafraîchir le modal des utilisateurs connectés
    async function refreshConnectedUsersModal() {
        try {
            const response = await fetch('/admin/connected-users-data', {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                credentials: 'same-origin'
            });

            if (!response.ok) throw new Error('Erreur réseau');

            const data = await response.json();

            // Mettre à jour le compteur dans le modal
            const modalCount = document.getElementById('modalConnectedCount');
            if (modalCount) modalCount.textContent = data.count;

            // Mettre à jour le tableau
            const tbody = document.getElementById('connectedUsersTableBody');
            if (tbody && data.users && data.users.length > 0) {
                tbody.innerHTML = data.users.map(user => `
                    <tr class="hover:bg-gray-50 transition" data-user-id="${user.id}">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 bg-gradient-to-br from-[#b31c79]/10 to-[#b31c79]/5 rounded-full flex items-center justify-center">
                                    <i class="fas fa-user text-[#b31c79] text-xs"></i>
                                </div>
                                <span class="text-sm font-medium text-gray-900">${escapeHtml(user.nom)} ${escapeHtml(user.prenom)}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600">${escapeHtml(user.email)}</td>
                        <td class="px-4 py-3 text-sm text-gray-500 font-mono">${escapeHtml(user.ip_address || 'N/A')}</td>
                        <td class="px-4 py-3 text-sm text-gray-500 last-activity">${user.last_activity_human}</td>
                        <td class="px-4 py-3 text-center">
                            <button onclick="forceLogout(${user.id}, '${escapeHtml(user.nom)} ${escapeHtml(user.prenom)}')"
                                    class="bg-red-50 hover:bg-red-100 text-red-600 px-3 py-1 rounded-lg text-xs font-medium transition flex items-center gap-1 mx-auto">
                                <i class="fas fa-sign-out-alt text-xs"></i>
                                Déconnecter
                            </button>
                        </td>
                    </tr>
                `).join('');
            } else if (tbody) {
                tbody.innerHTML = `
                    <tr id="noConnectedUsersRow">
                        <td colspan="5" class="px-4 py-8 text-center">
                            <div class="flex flex-col items-center">
                                <i class="fas fa-user-slash text-gray-300 text-3xl mb-2"></i>
                                <p class="text-gray-500 text-sm">Aucun utilisateur connecté</p>
                            </div>
                        </td>
                    </tr>
                `;
            }

        } catch (error) {
            console.error('Erreur rafraîchissement modal connectés:', error);
        }
    }

    // Rafraîchir le modal des connexions multiples
    async function refreshMultipleConnectionsModal() {
        try {
            const response = await fetch('/admin/multiple-connections-data', {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                credentials: 'same-origin'
            });

            if (!response.ok) throw new Error('Erreur réseau');

            const data = await response.json();

            // Mettre à jour le compteur dans le modal
            const modalCount = document.getElementById('modalMultipleCount');
            if (modalCount) modalCount.textContent = data.count;

            // Mettre à jour le tableau
            const tbody = document.getElementById('multipleConnectionsTableBody');
            if (tbody && data.users && data.users.length > 0) {
                tbody.innerHTML = data.users.map(user => `
                    <tr class="hover:bg-gray-50 transition" data-user-id="${user.id}">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 bg-amber-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-user text-amber-600 text-xs"></i>
                                </div>
                                <span class="text-sm font-medium text-gray-900">${escapeHtml(user.nom)} ${escapeHtml(user.prenom)}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600">${escapeHtml(user.email)}</td>
                        <td class="px-4 py-3 text-center">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-700">
                                <i class="fas fa-window-restart mr-1"></i>
                                ${user.session_count} sessions
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <button onclick="forceLogout(${user.id}, '${escapeHtml(user.nom)} ${escapeHtml(user.prenom)}')"
                                    class="bg-red-50 hover:bg-red-100 text-red-600 px-3 py-1 rounded-lg text-xs font-medium transition flex items-center gap-1 mx-auto">
                                <i class="fas fa-power-off text-xs"></i>
                                Tout déconnecter
                            </button>
                        </td>
                    </tr>
                `).join('');
            } else if (tbody) {
                tbody.innerHTML = `
                    <tr id="noMultipleConnectionsRow">
                        <td colspan="4" class="px-4 py-8 text-center">
                            <div class="flex flex-col items-center">
                                <i class="fas fa-check-circle text-gray-300 text-3xl mb-2"></i>
                                <p class="text-gray-500 text-sm">Aucune connexion multiple détectée</p>
                            </div>
                        </td>
                    </tr>
                `;
            }

        } catch (error) {
            console.error('Erreur rafraîchissement modal connexions multiples:', error);
        }
    }

    // Échapper les caractères HTML pour éviter les injections XSS
    function escapeHtml(str) {
        if (!str) return '';
        return str
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    // Fonctions pour les modals
    function openConnectedUsersModal() {
        isModalConnectedOpen = true;
        document.getElementById('connectedUsersModal').classList.remove('hidden');
        document.getElementById('connectedUsersModal').classList.add('flex');
        refreshConnectedUsersModal(); // Rafraîchir immédiatement
    }

    function closeConnectedUsersModal() {
        isModalConnectedOpen = false;
        document.getElementById('connectedUsersModal').classList.add('hidden');
        document.getElementById('connectedUsersModal').classList.remove('flex');
    }

    function openMultipleConnectionsModal() {
        isModalMultipleOpen = true;
        document.getElementById('multipleConnectionsModal').classList.remove('hidden');
        document.getElementById('multipleConnectionsModal').classList.add('flex');
        refreshMultipleConnectionsModal(); // Rafraîchir immédiatement
    }

    function closeMultipleConnectionsModal() {
        isModalMultipleOpen = false;
        document.getElementById('multipleConnectionsModal').classList.add('hidden');
        document.getElementById('multipleConnectionsModal').classList.remove('flex');
    }

    // Déconnexion forcée
    function forceLogout(userId, userName) {
        if (confirm(`Voulez-vous vraiment déconnecter ${userName} de toutes ses sessions ?`)) {
            fetch(`/admin/force-logout/${userId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': getCsrfToken()
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Rafraîchir les données après déconnexion
                    updateStats();
                    if (isModalConnectedOpen) refreshConnectedUsersModal();
                    if (isModalMultipleOpen) refreshMultipleConnectionsModal();
                    // Afficher une notification discrète
                    showNotification('success', data.message);
                } else {
                    showNotification('error', 'Erreur: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('error', 'Erreur lors de la déconnexion');
            });
        }
    }

    // Afficher une notification temporaire
    function showNotification(type, message) {
        const notification = document.createElement('div');
        notification.className = `fixed top-4 right-4 z-[100] px-4 py-3 rounded-lg shadow-lg ${
            type === 'success' ? 'bg-green-500' : 'bg-red-500'
        } text-white text-sm font-medium transition-all duration-300 transform translate-x-full`;
        notification.innerHTML = `
            <div class="flex items-center gap-2">
                <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i>
                <span>${message}</span>
            </div>
        `;
        document.body.appendChild(notification);

        // Animation d'entrée
        setTimeout(() => {
            notification.style.transform = 'translateX(0)';
        }, 10);

        // Disparition après 3 secondes
        setTimeout(() => {
            notification.style.transform = 'translateX(100%)';
            setTimeout(() => {
                notification.remove();
            }, 300);
        }, 3000);
    }

    // Fermer les modals en cliquant en dehors
    document.getElementById('connectedUsersModal').addEventListener('click', function(e) {
        if (e.target === this) closeConnectedUsersModal();
    });

    document.getElementById('multipleConnectionsModal').addEventListener('click', function(e) {
        if (e.target === this) closeMultipleConnectionsModal();
    });

    // Démarrer les mises à jour automatiques (toutes les 3 secondes)
    if (document.getElementById('connectedUsersCount')) {
        refreshInterval = setInterval(updateStats, 3000);
    }

    // Nettoyer l'intervalle quand la page est fermée
    window.addEventListener('beforeunload', function() {
        if (refreshInterval) {
            clearInterval(refreshInterval);
        }
    });
</script>

@endsection
