<div x-data="sidebar()" x-init="init()" class="flex h-screen overflow-hidden">

    <!-- Sidebar principale ultra compacte -->
    <aside class="w-12 h-screen bg-gradient-to-b from-[#b31c79] via-[#9c1863] to-[#7e3160] text-white flex flex-col items-center transition-all duration-300 pt-2 fixed shadow-lg z-40">

        <!-- Bouton toggle ultra compact -->
        <button @click="toggleSecondary()"
            class="mb-2 bg-white/20 backdrop-blur-sm p-1 rounded-lg hover:bg-white/30 transition-all duration-300 shadow-sm"
            :title="secondaryCollapsed ? 'Ouvrir' : 'Fermer'">
            <i class="fas fa-angle-right text-white text-xs transition-transform duration-300"
               :class="secondaryCollapsed ? '' : 'rotate-180'"></i>
        </button>

        <nav class="flex-1 w-full overflow-y-auto scrollbar-thin scrollbar-thumb-white/20 scrollbar-track-transparent px-1">
            <ul class="flex flex-col space-y-1 items-center pb-3">

                @permission('accueil.view')
                <li class="relative w-full">
                    <button @click="setActive('dashboard')"
                        :class="active === 'dashboard' ? 'bg-white/20 shadow-sm scale-105 border-l-2 border-white' : 'hover:bg-white/10'"
                        class="flex items-center justify-center w-full h-8 rounded-md transition-all duration-300 relative group sidebar-item"
                        data-tooltip="Tableau de bord">
                        <i class="fas fa-chart-pie text-sm transition-all duration-300"
                           :class="active === 'dashboard' ? 'text-white' : 'text-white/80 group-hover:text-white'"></i>
                    </button>
                </li>
                @endpermission

                @permission('recrutement.view')
                <li class="relative w-full">
                    <button @click="setActive('recrutement')"
                        :class="active === 'recrutement' ? 'bg-white/20 shadow-sm scale-105 border-l-2 border-white' : 'hover:bg-white/10'"
                        class="flex items-center justify-center w-full h-8 rounded-md transition-all duration-300 relative group sidebar-item"
                        data-tooltip="Recrutement">
                        <i class="fas fa-user-plus text-sm transition-all duration-300"
                           :class="active === 'recrutement' ? 'text-white' : 'text-white/80 group-hover:text-white'"></i>
                    </button>
                </li>
                @endpermission

                @permission('test_admission.view')
                <li class="relative w-full">
                    <button @click="setActive('test')"
                        :class="active === 'test' ? 'bg-white/20 shadow-sm scale-105 border-l-2 border-white' : 'hover:bg-white/10'"
                        class="flex items-center justify-center w-full h-8 rounded-md transition-all duration-300 relative group sidebar-item"
                        data-tooltip="Test admission">
                        <i class="fas fa-pencil-alt text-sm transition-all duration-300"
                           :class="active === 'test' ? 'text-white' : 'text-white/80 group-hover:text-white'"></i>
                    </button>
                </li>
                @endpermission

                @permission('tests.view')
                <li class="relative w-full">
                    <button @click="setActive('tests')"
                        :class="active === 'tests' ? 'bg-white/20 shadow-sm scale-105 border-l-2 border-white' : 'hover:bg-white/10'"
                        class="flex items-center justify-center w-full h-8 rounded-md transition-all duration-300 relative group sidebar-item"
                        data-tooltip="Tests">
                        <i class="fas fa-question-circle text-sm transition-all duration-300"
                           :class="active === 'tests' ? 'text-white' : 'text-white/80 group-hover:text-white'"></i>
                    </button>
                </li>
                @endpermission

                @permission('admission.view')
                <li class="relative w-full">
                    <button @click="setActive('admission')"
                        :class="active === 'admission' ? 'bg-white/20 shadow-sm scale-105 border-l-2 border-white' : 'hover:bg-white/10'"
                        class="flex items-center justify-center w-full h-8 rounded-md transition-all duration-300 relative group sidebar-item"
                        data-tooltip="Admission">
                        <i class="fas fa-check-double text-sm transition-all duration-300"
                           :class="active === 'admission' ? 'text-white' : 'text-white/80 group-hover:text-white'"></i>
                    </button>
                </li>
                @endpermission

                @permission('versements.view')
                <li class="relative w-full">
                    <button @click="setActive('Versement')"
                        :class="active === 'Versement' ? 'bg-white/20 shadow-sm scale-105 border-l-2 border-white' : 'hover:bg-white/10'"
                        class="flex items-center justify-center w-full h-8 rounded-md transition-all duration-300 relative group sidebar-item"
                        data-tooltip="Versement">
                        <i class="fas fa-credit-card text-sm transition-all duration-300"
                           :class="active === 'Versement' ? 'text-white' : 'text-white/80 group-hover:text-white'"></i>
                    </button>
                </li>
                @endpermission

                @permission('prospere.view')
                <li class="relative w-full">
                    <button @click="setActive('prospect')"
                        :class="active === 'prospect' ? 'bg-white/20 shadow-sm scale-105 border-l-2 border-white' : 'hover:bg-white/10'"
                        class="flex items-center justify-center w-full h-8 rounded-md transition-all duration-300 relative group sidebar-item"
                        data-tooltip="Prospects">
                        <i class="fas fa-seedling text-sm transition-all duration-300"
                           :class="active === 'prospect' ? 'text-white' : 'text-white/80 group-hover:text-white'"></i>
                    </button>
                </li>
                @endpermission

                @permission('memoire.view')
                <li class="relative w-full">
                    <button @click="setActive('memoire')"
                        :class="active === 'memoire' ? 'bg-white/20 shadow-sm scale-105 border-l-2 border-white' : 'hover:bg-white/10'"
                        class="flex items-center justify-center w-full h-8 rounded-md transition-all duration-300 relative group sidebar-item"
                        data-tooltip="Mémoires">
                        <i class="fas fa-book-open text-sm transition-all duration-300"
                           :class="active === 'memoire' ? 'text-white' : 'text-white/80 group-hover:text-white'"></i>
                    </button>
                </li>
                @endpermission
                @permission('eprojet.view')
                <li class="relative w-full">
                    <button @click="setActive('eprojet')"
                        :class="active === 'eprojet' ? 'bg-white/20 shadow-sm scale-105 border-l-2 border-white' : 'hover:bg-white/10'"
                        class="flex items-center justify-center w-full h-8 rounded-md transition-all duration-300 relative group sidebar-item"
                        data-tooltip="E-projets">
                        <i class="fas fa-project-diagram text-sm transition-all duration-300"
                        :class="active === 'eprojet' ? 'text-white' : 'text-white/80 group-hover:text-white'"></i>
                    </button>
                </li>
                @endpermission



                @permission('mouvement.view')
                <li class="relative w-full">
                    <button @click="setActive('mouvement')"
                        :class="active === 'mouvement' ? 'bg-white/20 shadow-sm scale-105 border-l-2 border-white' : 'hover:bg-white/10'"
                        class="flex items-center justify-center w-full h-8 rounded-md transition-all duration-300 relative group sidebar-item"
                        data-tooltip="Mouvement">
                        <i class="fas fa-arrows-spin text-sm transition-all duration-300"
                           :class="active === 'mouvement' ? 'text-white' : 'text-white/80 group-hover:text-white'"></i>
                    </button>
                </li>
                @endpermission

                @permission('fichiers.view')
                <li class="relative w-full">
                    <button @click="setActive('fichier')"
                        :class="active === 'fichier' ? 'bg-white/20 shadow-sm scale-105 border-l-2 border-white' : 'hover:bg-white/10'"
                        class="flex items-center justify-center w-full h-8 rounded-md transition-all duration-300 relative group sidebar-item"
                        data-tooltip="Fichier">
                        <i class="fas fa-file-alt text-sm transition-all duration-300"
                           :class="active === 'fichier' ? 'text-white' : 'text-white/80 group-hover:text-white'"></i>
                    </button>
                </li>
                @endpermission

                @permission('portail_interne.view')
                <li class="relative w-full">
                    <button @click="setActive('site')"
                        :class="active === 'site' ? 'bg-white/20 shadow-sm scale-105 border-l-2 border-white' : 'hover:bg-white/10'"
                        class="flex items-center justify-center w-full h-8 rounded-md transition-all duration-300 relative group sidebar-item"
                        data-tooltip="Site">
                        <i class="fas fa-globe text-sm transition-all duration-300"
                           :class="active === 'site' ? 'text-white' : 'text-white/80 group-hover:text-white'"></i>
                    </button>
                </li>
                @endpermission

                @permission('promotions.view')
                <li class="relative w-full">
                    <button @click="setActive('promo')"
                        :class="active === 'promo' ? 'bg-white/20 shadow-sm scale-105 border-l-2 border-white' : 'hover:bg-white/10'"
                        class="flex items-center justify-center w-full h-8 rounded-md transition-all duration-300 relative group sidebar-item"
                        data-tooltip="Promo">
                        <i class="fas fa-tag text-sm transition-all duration-300"
                           :class="active === 'promo' ? 'text-white' : 'text-white/80 group-hover:text-white'"></i>
                    </button>
                </li>
                @endpermission

                @permission('evenements.view')
                <li class="relative w-full">
                    <button @click="setActive('Evenements')"
                        :class="active === 'Evenements' ? 'bg-white/20 shadow-sm scale-105 border-l-2 border-white' : 'hover:bg-white/10'"
                        class="flex items-center justify-center w-full h-8 rounded-md transition-all duration-300 relative group sidebar-item"
                        data-tooltip="Événement">
                        <i class="fas fa-calendar-alt text-sm transition-all duration-300"
                           :class="active === 'Evenements' ? 'text-white' : 'text-white/80 group-hover:text-white'"></i>
                    </button>
                </li>
                @endpermission

                @permission('donnees.view')
                <li class="relative w-full">
                    <button @click="setActive('donnees')"
                        :class="active === 'donnees' ? 'bg-white/20 shadow-sm scale-105 border-l-2 border-white' : 'hover:bg-white/10'"
                        class="flex items-center justify-center w-full h-8 rounded-md transition-all duration-300 relative group sidebar-item"
                        data-tooltip="Données">
                        <i class="fas fa-chart-bar text-sm transition-all duration-300"
                           :class="active === 'donnees' ? 'text-white' : 'text-white/80 group-hover:text-white'"></i>
                    </button>
                </li>
                @endpermission

            </ul>
        </nav>
    </aside>

    <!-- Sidebar secondaire ultra compacte -->
    <aside
        :class="secondaryCollapsed ? 'w-0 opacity-0 pointer-events-none' : 'w-48 opacity-100'"
        class="h-screen bg-white text-gray-800 flex flex-col py-2 pl-1.5 shadow-lg transition-all duration-300 fixed z-30 border-r border-gray-200 overflow-hidden"
        style="margin-left: 3rem;">

        <!-- Nom de la page active -->
        <div class="flex items-center gap-1.5 px-2 py-2 border-b border-gray-100 mb-1">
            <div class="w-1 h-5 rounded-full bg-gradient-to-b from-[#b31c79] to-[#9c1863] shrink-0"></div>
            <span class="text-xs font-bold text-[#b31c79] truncate" x-text="{
                dashboard:   'Tableau de bord',
                recrutement: 'Recrutement',
                test:        'Test d\'admission',
                admission:   'Admission',
                Versement:   'Versement',
                prospect:    'Prospects',
                memoire:     'Mémoires',
                 eprojet:     'E-projets',
                mouvement:   'Mouvement',
                fichier:     'Fichiers',
                site:        'Portail',
                promo:       'Promotions',
                tests:       'Tests',
                Evenements:  'Événements',
                donnees:     'Données'
            }[active] || 'Tableau de bord'"></span>
        </div>

        <!-- SECTION DES MENUS ultra compacte -->
        <div class="flex-1 flex flex-col space-y-2 overflow-y-auto scrollbar-thin scrollbar-thumb-[#b31c79]/30 scrollbar-track-transparent px-1.5">

            <!-- Tableau de bord -->
            <template x-if="active === 'dashboard'">
                <div class="flex flex-col space-y-0.5">
                    <a href="{{ route('Accueil') }}"
                       class="relative px-2 py-1.5 rounded-md hover:bg-gradient-to-r hover:from-[#b31c79]/10 hover:to-[#9c1863]/10 transition-all duration-300 text-gray-700 hover:text-[#b31c79] text-xs font-medium hover:translate-x-0.5 flex items-center gap-1.5 group">
                        <div class="w-6 h-6 rounded-md bg-gradient-to-br from-blue-50 to-blue-100 flex items-center justify-center group-hover:from-[#b31c79]/10 group-hover:to-[#9c1863]/10">
                            <i class="fas fa-home text-[10px] text-blue-600 group-hover:text-[#b31c79]"></i>
                        </div>
                        <span class="flex-1 text-xs">Accueil</span>
                    </a>

                    @permission('users.view')
                    <a href="{{ route('Utilisateur') }}"
                       class="relative px-2 py-1.5 rounded-md hover:bg-gradient-to-r hover:from-[#b31c79]/10 hover:to-[#9c1863]/10 transition-all duration-300 text-gray-700 hover:text-[#b31c79] text-xs font-medium hover:translate-x-0.5 flex items-center gap-1.5 group">
                        <div class="w-6 h-6 rounded-md bg-gradient-to-br from-green-50 to-green-100 flex items-center justify-center group-hover:from-[#b31c79]/10 group-hover:to-[#9c1863]/10">
                            <i class="fas fa-users text-[10px] text-green-600 group-hover:text-[#b31c79]"></i>
                        </div>
                        <span class="flex-1 text-xs">Utilisateurs</span>
                    </a>
                    @endpermission

                    @permission('auditeurs.view')
                    <a href="{{ route('auditeur.add') }}"
                       class="relative px-2 py-1.5 rounded-md hover:bg-gradient-to-r hover:from-[#b31c79]/10 hover:to-[#9c1863]/10 transition-all duration-300 text-gray-700 hover:text-[#b31c79] text-xs font-medium hover:translate-x-0.5 flex items-center gap-1.5 group">
                        <div class="w-6 h-6 rounded-md bg-gradient-to-br from-indigo-50 to-indigo-100 flex items-center justify-center group-hover:from-[#b31c79]/10 group-hover:to-[#9c1863]/10">
                            <i class="fas fa-user-graduate text-[10px] text-indigo-600 group-hover:text-[#b31c79]"></i>
                        </div>
                        <span class="flex-1 text-xs">Auditeurs</span>
                    </a>
                    @endpermission

                    @permission('roles.view')
                    <a href="{{ route('roles.index') }}"
                       class="relative px-2 py-1.5 rounded-md hover:bg-gradient-to-r hover:from-[#b31c79]/10 hover:to-[#9c1863]/10 transition-all duration-300 text-gray-700 hover:text-[#b31c79] text-xs font-medium hover:translate-x-0.5 flex items-center gap-1.5 group">
                        <div class="w-6 h-6 rounded-md bg-gradient-to-br from-purple-50 to-purple-100 flex items-center justify-center group-hover:from-[#b31c79]/10 group-hover:to-[#9c1863]/10">
                            <i class="fas fa-user-shield text-[10px] text-purple-600 group-hover:text-[#b31c79]"></i>
                        </div>
                        <span class="flex-1 text-xs">Rôles</span>
                    </a>
                    @endpermission

                    @permission('roles.view')
                    <a href="{{ route('journal') }}"
                       class="relative px-2 py-1.5 rounded-md hover:bg-gradient-to-r hover:from-[#b31c79]/10 hover:to-[#9c1863]/10 transition-all duration-300 text-gray-700 hover:text-[#b31c79] text-xs font-medium hover:translate-x-0.5 flex items-center gap-1.5 group">
                        <div class="w-6 h-6 rounded-md bg-gradient-to-br from-purple-50 to-purple-100 flex items-center justify-center group-hover:from-[#b31c79]/10 group-hover:to-[#9c1863]/10">
                            <i class="fas fa-user-shield text-[10px] text-purple-600 group-hover:text-[#b31c79]"></i>
                        </div>
                        <span class="flex-1 text-xs">Journal Activités</span>
                    </a>
                    @endpermission
                </div>
            </template>

            @php
                $ecoles = \App\Models\Ecole::select('id', 'abreviation')->get();
            @endphp

            <!-- Prospère -->
            <template x-if="active === 'prospect'">
                <div class="flex flex-col space-y-0.5">
                    @permission('prospere.view')
                    @foreach ($ecoles as $ecole)
                        <a href="{{ route('prospere', ['ecole' => $ecole->id]) }}"
                            class="relative px-2 py-1 rounded-md hover:bg-gradient-to-r hover:from-[#b31c79]/10 hover:to-[#9c1863]/10 transition-all duration-300 text-gray-700 hover:text-[#b31c79] text-xs font-medium hover:translate-x-0.5 flex items-center gap-1.5 group">
                            <div class="w-5 h-5 rounded-md bg-gradient-to-br from-purple-50 to-purple-100 flex items-center justify-center shrink-0">
                                <span class="text-[8px] font-bold text-purple-600 group-hover:text-[#b31c79]">{{ substr($ecole->abreviation, 0, 2) }}</span>
                            </div>
                            <span class="flex-1 text-xs">{{ $ecole->abreviation }}</span>
                        </a>
                    @endforeach
                    @endpermission
                </div>
            </template>

            <!-- Mémoires -->
           <template x-if="active === 'memoire'">
    <div class="flex flex-col space-y-0.5">

        @permission('memoire.view')
        <a href="{{ route('memoire') }}"
           class="relative px-2 py-1 rounded-md hover:bg-gradient-to-r hover:from-[#b31c79]/10 hover:to-[#9c1863]/10 transition-all duration-300 text-gray-700 hover:text-[#b31c79] text-xs font-medium hover:translate-x-0.5 flex items-center gap-1.5 group">

            <div class="w-5 h-5 rounded-md bg-gradient-to-br from-pink-50 to-pink-100 flex items-center justify-center shrink-0">
                <span class="text-[8px] font-bold text-pink-600 group-hover:text-[#b31c79]">
                    M
                </span>
            </div>

            <span class="flex-1 text-xs">Voir mémoires</span>
        </a>
        @endpermission

    </div>
</template>

     <template x-if="active === 'eprojet'">
    <div class="flex flex-col space-y-0.5">

        @permission('eprojet.view')
        <a href="{{ route('eprojet') }}"
           class="relative px-2 py-1 rounded-md hover:bg-gradient-to-r hover:from-[#b31c79]/10 hover:to-[#9c1863]/10 transition-all duration-300 text-gray-700 hover:text-[#b31c79] text-xs font-medium hover:translate-x-0.5 flex items-center gap-1.5 group">

            <div class="w-5 h-5 rounded-md bg-gradient-to-br from-pink-50 to-pink-100 flex items-center justify-center shrink-0">
                <span class="text-[8px] font-bold text-pink-600 group-hover:text-[#b31c79]">
                    E
                </span>
            </div>

            <span class="flex-1 text-xs">Voir e-projets</span>
        </a>
        @endpermission

    </div>
</template>

            <!-- Recrutement -->
            <template x-if="active === 'recrutement'">
                <div class="flex flex-col space-y-0.5">
                    @permission('recrutement.view')
                    @foreach ($ecoles as $ecole)
                        <a href="{{ route('recrutement', ['ecole' => $ecole->id]) }}"
                            class="relative px-2 py-1 rounded-md hover:bg-gradient-to-r hover:from-[#b31c79]/10 hover:to-[#9c1863]/10 transition-all duration-300 text-gray-700 hover:text-[#b31c79] text-xs font-medium hover:translate-x-0.5 flex items-center gap-1.5 group">
                            <div class="w-5 h-5 rounded-md bg-gradient-to-br from-orange-50 to-orange-100 flex items-center justify-center shrink-0">
                                <span class="text-[8px] font-bold text-orange-600 group-hover:text-[#b31c79]">{{ substr($ecole->abreviation, 0, 2) }}</span>
                            </div>
                            <span class="flex-1 text-xs">{{ $ecole->abreviation }}</span>
                        </a>
                    @endforeach
                    @endpermission
                </div>
            </template>

            <!-- Test d'admission -->
            <template x-if="active === 'test'">
                <div class="flex flex-col space-y-0.5">
                    @permission('test_admission.view')
                    @foreach ($ecoles as $ecole)
                        <a href="{{ route('Test_admission', ['ecole' => $ecole->id]) }}"
                            class="relative px-2 py-1 rounded-md hover:bg-gradient-to-r hover:from-[#b31c79]/10 hover:to-[#9c1863]/10 transition-all duration-300 text-gray-700 hover:text-[#b31c79] text-xs font-medium hover:translate-x-0.5 flex items-center gap-1.5 group">
                            <div class="w-5 h-5 rounded-md bg-gradient-to-br from-blue-50 to-blue-100 flex items-center justify-center shrink-0">
                                <span class="text-[8px] font-bold text-blue-600 group-hover:text-[#b31c79]">{{ substr($ecole->abreviation, 0, 2) }}</span>
                            </div>
                            <span class="flex-1 text-xs">{{ $ecole->abreviation }}</span>
                        </a>
                    @endforeach
                    @endpermission
                </div>
            </template>

            <!-- Admission -->
            <template x-if="active === 'admission'">
                <div class="flex flex-col space-y-0.5">
                    @permission('admission.view')
                    @foreach ($ecoles as $ecole)
                        <a href="{{ route('Admission', ['ecole' => $ecole->id]) }}"
                            class="relative px-2 py-1 rounded-md hover:bg-gradient-to-r hover:from-[#b31c79]/10 hover:to-[#9c1863]/10 transition-all duration-300 text-gray-700 hover:text-[#b31c79] text-xs font-medium hover:translate-x-0.5 flex items-center gap-1.5 group">
                            <div class="w-5 h-5 rounded-md bg-gradient-to-br from-green-50 to-green-100 flex items-center justify-center shrink-0">
                                <span class="text-[8px] font-bold text-green-600 group-hover:text-[#b31c79]">{{ substr($ecole->abreviation, 0, 2) }}</span>
                            </div>
                            <span class="flex-1 text-xs">{{ $ecole->abreviation }}</span>
                        </a>
                    @endforeach
                    @endpermission
                </div>
            </template>

            <!-- Versement -->
            <template x-if="active === 'Versement'">
                <div class="flex flex-col space-y-0.5">
                    @permission('versements.view')
                    @foreach ($ecoles as $ecole)
                        <a href="{{ route('Versement', ['ecole' => $ecole->id]) }}"
                            class="relative px-2 py-1 rounded-md hover:bg-gradient-to-r hover:from-[#b31c79]/10 hover:to-[#9c1863]/10 transition-all duration-300 text-gray-700 hover:text-[#b31c79] text-xs font-medium hover:translate-x-0.5 flex items-center gap-1.5 group">
                            <div class="w-5 h-5 rounded-md bg-gradient-to-br from-yellow-50 to-yellow-100 flex items-center justify-center shrink-0">
                                <span class="text-[8px] font-bold text-yellow-600 group-hover:text-[#b31c79]">{{ substr($ecole->abreviation, 0, 2) }}</span>
                            </div>
                            <span class="flex-1 text-xs">{{ $ecole->abreviation }}</span>
                        </a>
                    @endforeach
                    @endpermission
                </div>
            </template>

            <!-- Mouvement -->
            <template x-if="active === 'mouvement'">
                <div class="flex flex-col space-y-0.5">
                    @permission('mouvement.view')
                    @foreach ($ecoles as $ecole)
                        <a href="{{ route('Mouvement', ['ecole' => $ecole->id]) }}"
                            class="relative px-2 py-1 rounded-md hover:bg-gradient-to-r hover:from-[#b31c79]/10 hover:to-[#9c1863]/10 transition-all duration-300 text-gray-700 hover:text-[#b31c79] text-xs font-medium hover:translate-x-0.5 flex items-center gap-1.5 group">
                            <div class="w-5 h-5 rounded-md bg-gradient-to-br from-indigo-50 to-indigo-100 flex items-center justify-center shrink-0">
                                <span class="text-[8px] font-bold text-indigo-600 group-hover:text-[#b31c79]">{{ substr($ecole->abreviation, 0, 2) }}</span>
                            </div>
                            <span class="flex-1 text-xs">{{ $ecole->abreviation }}</span>
                        </a>
                    @endforeach
                    @endpermission
                </div>
            </template>

            <!-- Fichier -->
            <template x-if="active === 'fichier'">
                <div class="flex flex-col space-y-0.5">
                    @permission('fichiers.create')
                    <a href="{{ route('Add_files') }}"
                       class="relative px-2 py-1.5 rounded-md hover:bg-gradient-to-r hover:from-[#b31c79]/10 hover:to-[#9c1863]/10 transition-all duration-300 text-gray-700 hover:text-[#b31c79] text-xs font-medium hover:translate-x-0.5 flex items-center gap-1.5 group">
                        <div class="w-6 h-6 rounded-md bg-gradient-to-br from-teal-50 to-teal-100 flex items-center justify-center">
                            <i class="fas fa-plus text-[10px] text-teal-600 group-hover:text-[#b31c79]"></i>
                        </div>
                        <span class="flex-1 text-xs">Ajouter</span>
                    </a>
                    @endpermission
                    @permission('fichiers.view')
                    <a href="{{ route('see_file') }}"
                       class="relative px-2 py-1.5 rounded-md hover:bg-gradient-to-r hover:from-[#b31c79]/10 hover:to-[#9c1863]/10 transition-all duration-300 text-gray-700 hover:text-[#b31c79] text-xs font-medium hover:translate-x-0.5 flex items-center gap-1.5 group">
                        <div class="w-6 h-6 rounded-md bg-gradient-to-br from-cyan-50 to-cyan-100 flex items-center justify-center">
                            <i class="fas fa-folder-open text-[10px] text-cyan-600 group-hover:text-[#b31c79]"></i>
                        </div>
                        <span class="flex-1 text-xs">Liste</span>
                    </a>
                    @endpermission
                </div>
            </template>

            <!-- Site -->
            <template x-if="active === 'site'">
                <div class="flex flex-col space-y-0.5">
                    @permission('portail_public.view')
                    <a href="{{ route('redirect_public') }}"
                       class="relative px-2 py-1.5 rounded-md hover:bg-gradient-to-r hover:from-[#b31c79]/10 hover:to-[#9c1863]/10 transition-all duration-300 text-gray-700 hover:text-[#b31c79] text-xs font-medium hover:translate-x-0.5 flex items-center gap-1.5 group">
                        <div class="w-6 h-6 rounded-md bg-gradient-to-br from-sky-50 to-sky-100 flex items-center justify-center">
                            <i class="fas fa-globe text-[10px] text-sky-600 group-hover:text-[#b31c79]"></i>
                        </div>
                        <span class="flex-1 text-xs">Public</span>
                    </a>
                    @endpermission
                    @permission('portail_interne.view')
                    <a href="{{ route('redirect_interne') }}"
                       class="relative px-2 py-1.5 rounded-md hover:bg-gradient-to-r hover:from-[#b31c79]/10 hover:to-[#9c1863]/10 transition-all duration-300 text-gray-700 hover:text-[#b31c79] text-xs font-medium hover:translate-x-0.5 flex items-center gap-1.5 group">
                        <div class="w-6 h-6 rounded-md bg-gradient-to-br from-violet-50 to-violet-100 flex items-center justify-center">
                            <i class="fas fa-lock text-[10px] text-violet-600 group-hover:text-[#b31c79]"></i>
                        </div>
                        <span class="flex-1 text-xs">Interne</span>
                    </a>
                    @endpermission
                    @permission('personnalite.view')
                    <a href="{{ route('personnalite.index') }}"
                       class="relative px-2 py-1.5 rounded-md hover:bg-gradient-to-r hover:from-[#b31c79]/10 hover:to-[#9c1863]/10 transition-all duration-300 text-gray-700 hover:text-[#b31c79] text-xs font-medium hover:translate-x-0.5 flex items-center gap-1.5 group">
                        <div class="w-6 h-6 rounded-md bg-gradient-to-br from-amber-50 to-amber-100 flex items-center justify-center">
                            <i class="fas fa-star text-[10px] text-amber-600 group-hover:text-[#b31c79]"></i>
                        </div>
                        <span class="flex-1 text-xs">Personnalités</span>
                    </a>
                    @endpermission
                </div>
            </template>

            <!-- Promo -->
            <template x-if="active === 'promo'">
                <div class="flex flex-col space-y-0.5">
                    @permission('ecoles.view')
                    <a href="{{ route('dashboard.add_school') }}"
                       class="relative px-2 py-1.5 rounded-md hover:bg-gradient-to-r hover:from-[#b31c79]/10 hover:to-[#9c1863]/10 transition-all duration-300 text-gray-700 hover:text-[#b31c79] text-xs font-medium hover:translate-x-0.5 flex items-center gap-1.5 group">
                        <div class="w-6 h-6 rounded-md bg-gradient-to-br from-rose-50 to-rose-100 flex items-center justify-center">
                            <i class="fas fa-school text-[10px] text-rose-600 group-hover:text-[#b31c79]"></i>
                        </div>
                        <span class="flex-1 text-xs">Écoles</span>
                    </a>
                    @endpermission
                    @permission('promotions.view')
                    <a href="{{ route('add_promo') }}"
                       class="relative px-2 py-1.5 rounded-md hover:bg-gradient-to-r hover:from-[#b31c79]/10 hover:to-[#9c1863]/10 transition-all duration-300 text-gray-700 hover:text-[#b31c79] text-xs font-medium hover:translate-x-0.5 flex items-center gap-1.5 group">
                        <div class="w-6 h-6 rounded-md bg-gradient-to-br from-fuchsia-50 to-fuchsia-100 flex items-center justify-center">
                            <i class="fas fa-graduation-cap text-[10px] text-fuchsia-600 group-hover:text-[#b31c79]"></i>
                        </div>
                        <span class="flex-1 text-xs">Promotions</span>
                    </a>
                    @endpermission
                </div>
            </template>

            <!-- Tests -->
            <template x-if="active === 'tests'">
                <div class="flex flex-col space-y-0.5">
                    @permission('tests.create')
                    <a href="{{ route('add_test') }}"
                       class="relative px-2 py-1.5 rounded-md hover:bg-gradient-to-r hover:from-[#b31c79]/10 hover:to-[#9c1863]/10 transition-all duration-300 text-gray-700 hover:text-[#b31c79] text-xs font-medium hover:translate-x-0.5 flex items-center gap-1.5 group">
                        <div class="w-6 h-6 rounded-md bg-gradient-to-br from-indigo-50 to-indigo-100 flex items-center justify-center">
                            <i class="fas fa-clipboard-list text-[10px] text-indigo-600 group-hover:text-[#b31c79]"></i>
                        </div>
                        <span class="flex-1 text-xs">Tests</span>
                    </a>
                    @endpermission
                    @permission('tests.view')
                    <a href="{{ route('see_test') }}"
                       class="relative px-2 py-1.5 rounded-md hover:bg-gradient-to-r hover:from-[#b31c79]/10 hover:to-[#9c1863]/10 transition-all duration-300 text-gray-700 hover:text-[#b31c79] text-xs font-medium hover:translate-x-0.5 flex items-center gap-1.5 group">
                        <div class="w-6 h-6 rounded-md bg-gradient-to-br from-emerald-50 to-emerald-100 flex items-center justify-center">
                            <i class="fas fa-clipboard-check text-[10px] text-emerald-600 group-hover:text-[#b31c79]"></i>
                        </div>
                        <span class="flex-1 text-xs">Réponses</span>
                    </a>
                    @endpermission
                </div>
            </template>

            <!-- Événements -->
            <template x-if="active === 'Evenements'">
                <div class="flex flex-col space-y-0.5">
                    @permission('report.view')
                    <a href="{{ route('evenements.index') }}"
                       class="relative px-2 py-1.5 rounded-md hover:bg-gradient-to-r hover:from-[#b31c79]/10 hover:to-[#9c1863]/10 transition-all duration-300 text-gray-700 hover:text-[#b31c79] text-xs font-medium hover:translate-x-0.5 flex items-center gap-1.5 group">
                        <div class="w-6 h-6 rounded-md bg-gradient-to-br from-lime-50 to-lime-100 flex items-center justify-center">
                            <i class="fas fa-chart-bar text-[10px] text-lime-600 group-hover:text-[#b31c79]"></i>
                        </div>
                        <span class="flex-1 text-xs">Événements</span>
                    </a>
                    @endpermission
                </div>
            </template>

            <!-- Données -->
            <template x-if="active === 'donnees'">
                <div class="flex flex-col space-y-0.5">
                    @permission('donnees.view')
                    <a href="#"
                       class="relative px-2 py-1.5 rounded-md hover:bg-gradient-to-r hover:from-[#b31c79]/10 hover:to-[#9c1863]/10 transition-all duration-300 text-gray-700 hover:text-[#b31c79] text-xs font-medium hover:translate-x-0.5 flex items-center gap-1.5 group">
                        <div class="w-6 h-6 rounded-md bg-gradient-to-br from-pink-50 to-pink-100 flex items-center justify-center">
                            <i class="fas fa-chart-pie text-[10px] text-pink-600 group-hover:text-[#b31c79]"></i>
                        </div>
                        <span class="flex-1 text-xs">Stats</span>
                    </a>
                    @endpermission
                    @permission('donnees.view')
                    <a href="{{ route('importation.index') }}"
                       class="relative px-2 py-1.5 rounded-md hover:bg-gradient-to-r hover:from-[#b31c79]/10 hover:to-[#9c1863]/10 transition-all duration-300 text-gray-700 hover:text-[#b31c79] text-xs font-medium hover:translate-x-0.5 flex items-center gap-1.5 group">
                        <div class="w-6 h-6 rounded-md bg-gradient-to-br from-blue-50 to-blue-100 flex items-center justify-center">
                            <i class="fas fa-download text-[10px] text-blue-600 group-hover:text-[#b31c79]"></i>
                        </div>
                        <span class="flex-1 text-xs">Import</span>
                    </a>
                    @endpermission
                </div>
            </template>

        </div>
    </aside>

    <!-- Navbar + Contenu principal -->
    <div
        class="flex-1 flex flex-col overflow-hidden transition-all duration-300"
        :style="`margin-left: ${secondaryCollapsed ? '3rem' : '15rem'}`">

        <!-- Navbar ultra compacte -->
        <nav class="h-12 bg-white flex items-center justify-between px-3 shadow-sm flex-shrink-0 z-20 border-b border-gray-200">

            <div class="flex items-center space-x-2"></div>

            <!-- Nom de l'utilisateur connecté (centre) -->
            <div class="flex items-center justify-center">
                <div class="text-center">
                    <h1 class="text-sm font-bold bg-gradient-to-r from-[#b31c79] to-[#9c1863] bg-clip-text text-transparent">
                        {{ auth()->user()->prenom }} {{ auth()->user()->nom }}
                    </h1>
                    <p class="text-[8px] text-gray-500">Admin</p>
                </div>
            </div>

            <!-- Actions (droite) -->
            <div class="flex items-center space-x-1.5" x-data="{ openParam: false }">

                <div class="relative group">
                    <button class="relative p-1.5 rounded-md bg-gradient-to-br from-gray-50 to-gray-100 hover:from-[#b31c79]/10 hover:to-[#9c1863]/10 transition" title="Notifications">
                        <i class="fas fa-bell text-gray-600 group-hover:text-[#b31c79] text-xs"></i>
                        <span class="absolute -top-1 -right-1 w-3.5 h-3.5 bg-red-500 text-white text-[6px] rounded-full flex items-center justify-center shadow">3</span>
                    </button>
                </div>

                <div class="relative">
                    <button @click="openParam = !openParam"
                            class="flex items-center gap-1 p-1 pr-2 rounded-md bg-gradient-to-br from-gray-50 to-gray-100 hover:from-[#b31c79]/10 hover:to-[#9c1863]/10 transition group">
                        <div class="w-7 h-7 rounded-full bg-gradient-to-br from-[#b31c79] to-[#9c1863] flex items-center justify-center text-white font-bold text-[10px] shadow-sm">
                            {{ strtoupper(substr(auth()->user()->prenom, 0, 1)) }}{{ strtoupper(substr(auth()->user()->nom, 0, 1)) }}
                        </div>
                        <i class="fas fa-chevron-down text-gray-600 group-hover:text-[#b31c79] text-[8px]" :class="openParam ? 'rotate-180' : ''"></i>
                    </button>

                    <div x-show="openParam" @click.away="openParam = false"
                         class="absolute right-0 mt-1 w-44 bg-white border border-gray-200 rounded-md shadow-lg z-50 text-xs">
                        <div class="bg-gradient-to-r from-[#b31c79] to-[#9c1863] px-2 py-2 text-white">
                            <p class="font-bold text-[10px]">{{ auth()->user()->prenom }} {{ auth()->user()->nom }}</p>
                            <p class="text-[8px] text-white/80">{{ auth()->user()->email }}</p>
                        </div>
                        <div class="py-0.5">
                            <a href="{{ route('profil') }}" class="flex items-center gap-1.5 px-2 py-1 text-[10px] text-gray-700 hover:bg-[#b31c79]/10">
                                <i class="fas fa-user w-3 text-gray-400 text-[8px]"></i>
                                <span>Profil</span>
                            </a>
                            <a href="#" class="flex items-center gap-1.5 px-2 py-1 text-[10px] text-gray-700 hover:bg-[#b31c79]/10">
                                <i class="fas fa-cog w-3 text-gray-400 text-[8px]"></i>
                                <span>Paramètres</span>
                            </a>
                        </div>
                        <div class="border-t border-gray-200">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="flex items-center gap-1.5 w-full px-2 py-1 text-[10px] text-red-600 hover:bg-red-50">
                                    <i class="fas fa-sign-out-alt w-3 text-[8px]"></i>
                                    <span>Déconnexion</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Contenu principal -->
        <main class="flex-1 overflow-auto bg-gray-50" style="height: calc(100vh - 3rem);">
            @yield('content')
        </main>
    </div>
</div>

<script>
function sidebar() {
    return {
        active: 'dashboard',
        secondaryCollapsed: false,

        init() {
            const savedActive = localStorage.getItem('activeMenu');
            if (savedActive) this.active = savedActive;

            const secondaryCollapsed = localStorage.getItem('secondaryCollapsed');
            if (secondaryCollapsed !== null) this.secondaryCollapsed = JSON.parse(secondaryCollapsed);

            this.initTooltips();
        },

        toggleSecondary() {
            this.secondaryCollapsed = !this.secondaryCollapsed;
            localStorage.setItem('secondaryCollapsed', JSON.stringify(this.secondaryCollapsed));
        },

        setActive(menu) {
            this.active = menu;
            localStorage.setItem('activeMenu', menu);
            if (this.secondaryCollapsed) {
                this.secondaryCollapsed = false;
                localStorage.setItem('secondaryCollapsed', 'false');
            }
        },

        initTooltips() {
            document.querySelectorAll('.sidebar-item').forEach(item => {
                const tooltipText = item.getAttribute('data-tooltip');

                item.addEventListener('mouseenter', () => {
                    if (item._currentTooltip) item._currentTooltip.remove();

                    const rect = item.getBoundingClientRect();
                    const tooltip = document.createElement('div');

                    tooltip.style.cssText = `
                        position: fixed;
                        left: ${rect.right + 6}px;
                        top: ${rect.top + rect.height / 2}px;
                        transform: translateY(-50%);
                        background-color: #1f2937;
                        color: white;
                        padding: 3px 8px;
                        border-radius: 3px;
                        font-size: 10px;
                        white-space: nowrap;
                        z-index: 99999;
                        pointer-events: none;
                        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
                        animation: tooltipFadeIn 0.15s ease-out;
                    `;

                    const arrow = document.createElement('div');
                    arrow.style.cssText = `
                        position: absolute;
                        right: 100%;
                        top: 50%;
                        transform: translateY(-50%);
                        border: 4px solid transparent;
                        border-right-color: #1f2937;
                    `;
                    tooltip.appendChild(arrow);
                    tooltip.appendChild(document.createTextNode(tooltipText));
                    document.body.appendChild(tooltip);
                    item._currentTooltip = tooltip;
                });

                item.addEventListener('mouseleave', () => {
                    if (item._currentTooltip) {
                        item._currentTooltip.remove();
                        item._currentTooltip = null;
                    }
                });
            });
        }
    }
}
</script>

<style>
@keyframes tooltipFadeIn {
    from { opacity: 0; transform: translateY(-50%) translateX(-3px); }
    to   { opacity: 1; transform: translateY(-50%) translateX(0); }
}
.sidebar-item { position: relative !important; }
@media (max-width: 768px) { aside { z-index: 60; } }
</style>
