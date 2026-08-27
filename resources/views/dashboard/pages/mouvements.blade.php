@extends('dashboard.layouts.dashboard')

@section('title', 'Mouvement')

@section('content')

<div class="p-2 space-y-2 bg-gray-50 min-h-screen">

    {{-- HEADER RÉDUIT --}}
    <div class="bg-gradient-to-r from-[#b31c79] via-[#9c1863] to-[#b31c79] rounded-xl shadow-lg p-3">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="bg-white/20 p-1.5 rounded-lg">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                    </svg>
                </div>
                <div>
                    <h1 class="text-lg font-bold text-white">Gestion des Mouvements</h1>
                    <p class="text-white/80 text-[10px]">Réinscriptions, Reports et Abandons {{ $ecoleName ?? '' }}</p>
                </div>
            </div>
            <div class="bg-white/20 backdrop-blur-sm rounded-lg px-2 py-1">
                <p class="text-white/80 text-[8px]">École</p>
                <p class="text-white font-bold text-[9px]">{{ $ecoleName ?? 'Toutes' }}</p>
            </div>
        </div>
    </div>

    {{-- CARTE ACTIONS RÉDUITE --}}
    <div class="bg-white rounded-xl shadow-lg overflow-hidden border-t-2 border-[#b31c79]">

        <div class="px-3 py-2 border-b bg-gray-50">
            <h2 class="text-sm font-bold text-gray-800 flex items-center">
                <svg class="w-4 h-4 mr-1 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
                Actions Rapides
            </h2>
        </div>

        {{-- GRILLE DES ACTIONS RÉDUITE --}}
        <div class="p-3">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-2">
                @permission('reinscription.view')
                {{-- RÉINSCRIPTION --}}
                <a href="{{ route('Reinscrit', ['ecole' => request('ecole')]) }}"
                   class="group relative overflow-hidden bg-gradient-to-r from-[#b31c79] via-[#9c1863] to-[#b31c79] rounded-xl p-3 text-white shadow hover:shadow-lg transition-all duration-300">
                    <div class="absolute top-0 right-0 w-16 h-16 bg-white/10 rounded-full -mr-8 -mt-8 group-hover:scale-150 transition-transform duration-500"></div>
                    <div class="relative z-10">
                        <div class="flex items-center justify-between mb-2">
                            <div class="bg-white/20 backdrop-blur-sm rounded-lg p-1.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                                </svg>
                            </div>
                            <svg class="w-3 h-3 opacity-50 group-hover:opacity-100 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </div>
                        <h3 class="text-base font-bold mb-0.5">Réinscription</h3>
                        <p class="text-white/90 text-[8px]">Gérer les réinscriptions</p>
                    </div>
                </a>
                @endpermission
                @permission('report.view')

                {{-- REPORT --}}
                <a href="{{ route('Report', ['ecole' => request('ecole')]) }}"
                   class="group relative overflow-hidden bg-gradient-to-r from-[#b31c79] via-[#9c1863] to-[#b31c79] rounded-xl p-3 text-white shadow hover:shadow-lg transition-all duration-300">
                    <div class="absolute top-0 right-0 w-16 h-16 bg-white/10 rounded-full -mr-8 -mt-8 group-hover:scale-150 transition-transform duration-500"></div>
                    <div class="relative z-10">
                        <div class="flex items-center justify-between mb-2">
                            <div class="bg-white/20 backdrop-blur-sm rounded-lg p-1.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <svg class="w-3 h-3 opacity-50 group-hover:opacity-100 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </div>
                        <h3 class="text-base font-bold mb-0.5">Report</h3>
                        <p class="text-white/90 text-[8px]">Gérer les reports</p>
                    </div>
                </a>
                @endpermission


                        
                @permission('report.view')

                {{-- SPECIALITE --}}
                <a href="{{ route('specialite', ['ecole' => request('ecole')]) }}"
                   class="group relative overflow-hidden bg-gradient-to-r from-[#b31c79] via-[#9c1863] to-[#b31c79] rounded-xl p-3 text-white shadow hover:shadow-lg transition-all duration-300">
                    <div class="absolute top-0 right-0 w-16 h-16 bg-white/10 rounded-full -mr-8 -mt-8 group-hover:scale-150 transition-transform duration-500"></div>
                    <div class="relative z-10">
                        <div class="flex items-center justify-between mb-2">
                            <div class="bg-white/20 backdrop-blur-sm rounded-lg p-1.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <svg class="w-3 h-3 opacity-50 group-hover:opacity-100 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </div>
                        <h3 class="text-base font-bold mb-0.5">Specialité</h3>
                        <p class="text-white/90 text-[8px]">Gestion specialité</p>
                    </div>
                </a>
                @endpermission

                @permission('abandon.view')

                {{-- ABANDON --}}
                <a href="{{ route('Abandon', ['ecole' => request('ecole')]) }}"
                   class="group relative overflow-hidden bg-gradient-to-r from-[#b31c79] via-[#9c1863] to-[#b31c79] rounded-xl p-3 text-white shadow hover:shadow-lg transition-all duration-300">
                    <div class="absolute top-0 right-0 w-16 h-16 bg-white/10 rounded-full -mr-8 -mt-8 group-hover:scale-150 transition-transform duration-500"></div>
                    <div class="relative z-10">
                        <div class="flex items-center justify-between mb-2">
                            <div class="bg-white/20 backdrop-blur-sm rounded-lg p-1.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7a4 4 0 11-8 0 4 4 0 018 0zM9 14a6 6 0 00-6 6v1h12v-1a6 6 0 00-6-6zM21 12h-6"/>
                                </svg>
                            </div>
                            <svg class="w-3 h-3 opacity-50 group-hover:opacity-100 group-hover:translate-x-1 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </div>
                        <h3 class="text-base font-bold mb-0.5">Abandon</h3>
                        <p class="text-white/90 text-[8px]">Gérer les abandons</p>
                    </div>
                </a>
                @endpermission

            </div>
        </div>

        {{-- INFORMATIONS RÉDUITES --}}
        <div class="px-3 py-2 bg-purple-50 border-t border-gray-200">
            <div class="flex items-start gap-2">
                <svg class="w-3 h-3 text-[#b31c79] mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div>
                    <p class="text-[8px] text-gray-600">
                        <strong>Réinscription</strong> · <strong>Report</strong> · <strong>Specialité</strong> · <strong>Abandon</strong>
                    </p>
                </div>
            </div>
        </div>

    </div>

    {{-- STATISTIQUES RAPIDES RÉDUITES --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-2">

        <div class="bg-white rounded-lg shadow p-3 border-l-2 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-[8px] text-gray-600 font-medium">Réinscriptions</p>
                    <p class="text-lg font-bold text-gray-800">-</p>
                </div>
                <div class="bg-green-100 rounded-full p-1.5">
                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-3 border-l-2 border-orange-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-[8px] text-gray-600 font-medium">Reports</p>
                    <p class="text-lg font-bold text-gray-800">-</p>
                </div>
                <div class="bg-orange-100 rounded-full p-1.5">
                    <svg class="w-4 h-4 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-3 border-l-2 border-orange-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-[8px] text-gray-600 font-medium">Specialité</p>
                    <p class="text-lg font-bold text-gray-800">-</p>
                </div>
                <div class="bg-orange-100 rounded-full p-1.5">
                    <svg class="w-4 h-4 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-3 border-l-2 border-red-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-[8px] text-gray-600 font-medium">Abandons</p>
                    <p class="text-lg font-bold text-gray-800">-</p>
                </div>
                <div class="bg-red-100 rounded-full p-1.5">
                    <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7a4 4 0 11-8 0 4 4 0 018 0zM9 14a6 6 0 00-6 6v1h12v-1a6 6 0 00-6-6zM21 12h-6"/>
                    </svg>
                </div>
            </div>
        </div>

    </div>

</div>

@endsection
