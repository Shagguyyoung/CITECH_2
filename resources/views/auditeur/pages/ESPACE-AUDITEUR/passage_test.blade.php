@extends('auditeur.layouts.app')

@section('title', 'Passage de Test')

@section('content')

<div x-data="testPassageApp()" class="min-h-screen bg-gray-50">

    {{-- HEADER AVEC TIMER --}}
    <div class="bg-[#f24c21] shadow-2xl sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold text-white">{{ $test->titre }}</h1>
                    <p class="text-white/80 text-sm">{{ $user->nom }} {{ $user->prenoms }}</p>
                </div>

                {{-- TIMER --}}
                <div class="bg-white rounded-lg px-6 py-3 shadow-lg">
                    <div class="flex items-center gap-3">
                        <i class="fas fa-clock text-[#f24c21] text-2xl"></i>
                        <div>
                            <p class="text-xs text-gray-500">Temps restant</p>
                            <p class="text-2xl font-bold" :class="tempsRestantMinutes < 5 ? 'text-[#f24c21]' : 'text-gray-800'" x-text="formatTime()"></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL AVERTISSEMENT --}}
    <div x-show="showWarning"
         x-cloak
         @click.away="closeWarning()"
         class="fixed inset-0 bg-black bg-opacity-80 z-[100] flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-2xl max-w-md w-full p-6 animate-pulse border-2 border-[#f24c21]">
            <div class="text-center">
                <i class="fas fa-exclamation-triangle text-[#f24c21] text-6xl mb-4"></i>
                <h2 class="text-2xl font-bold text-[#f24c21] mb-2">ATTENTION!</h2>
                <p class="text-gray-700 mb-4">
                    Vous avez changé d'onglet ou quitté la fenêtre du test.
                    <br><span class="font-bold">Tentative: <span x-text="warningCount"></span>/3</span>
                </p>
                <p class="text-sm text-gray-600 mb-6">
                    Après 3 tentatives, le test sera automatiquement soumis.
                </p>
                <button @click="closeWarning()"
                        class="px-6 py-3 bg-[#f24c21] text-white rounded-lg font-bold hover:bg-black transition-colors">
                    J'ai compris, continuer le test
                </button>
            </div>
        </div>
    </div>

   {{-- MODAL RÉSULTAT --}}
<div
    x-show="showResultModal"
    x-cloak
    class="fixed inset-0 z-[100] flex items-center justify-center bg-black/90 p-4"
>
    <div
        class="w-full max-w-lg overflow-hidden rounded-2xl bg-white shadow-2xl transform transition-all"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-90"
        x-transition:enter-end="opacity-100 scale-100"
    >

        {{-- Header --}}
        <div class="bg-black px-6 py-8 text-center">
            <div class="mb-4">
                <i class="fas fa-check-circle text-[#f24c21] text-7xl animate-bounce"></i>
            </div>

            <h2 class="text-3xl font-extrabold text-white mb-2">
                Test terminé 🎉
            </h2>

            <p class="text-white/80 text-sm md:text-base">
                Félicitations pour avoir complété le test
            </p>
        </div>

        {{-- Footer --}}
        <div class="p-6">
            <button
                @click="redirectToTests()"
                class="w-full flex items-center justify-center gap-2 rounded-xl bg-[#f24c21] px-6 py-4 text-lg font-bold text-white transition-all hover:bg-black hover:shadow-xl hover:scale-[1.02]"
            >
                <i class="fas fa-arrow-left"></i>
                Retour 
            </button>
        </div>

    </div>
</div>


    {{-- CONTENU PRINCIPAL --}}
    <div class="max-w-7xl mx-auto px-6 py-8">
        <div class="bg-white rounded-xl shadow-2xl p-8 border border-gray-200">

            {{-- ALERTE DÉMARRAGE --}}
            <div x-show="!testStarted" class="text-center py-12">
                <i class="fas fa-play-circle text-[#f24c21] text-6xl mb-6"></i>
                <h2 class="text-3xl font-bold text-gray-800 mb-4">Prêt à commencer?</h2>
                <p class="text-gray-600 mb-6">
                    Durée du test: <strong>{{ $test->duree_minutes }} minutes</strong>
                    <br>Nombre de questions: <strong x-text="totalQuestions"></strong>
                </p>

                <div class="mb-8 p-6 bg-red-50 border-2 border-red-200 rounded-xl max-w-2xl mx-auto">
                    <h3 class="font-bold text-red-800 mb-4 flex items-center gap-2">
                        <i class="fas fa-shield-alt"></i>
                        Règles importantes
                    </h3>
                    <ul class="text-left text-sm text-red-700 space-y-2">
                        <li><i class="fas fa-check mr-2"></i>Ne quittez pas cette page pendant le test</li>
                        <li><i class="fas fa-check mr-2"></i>Ne changez pas d'onglet (3 tentatives maximum)</li>
                        <li><i class="fas fa-check mr-2"></i>Le test sera soumis automatiquement à la fin du temps</li>
                        <li><i class="fas fa-check mr-2"></i>Assurez-vous d'avoir une connexion stable</li>
                    </ul>
                </div>

                <button @click="startTest()"
                        class="px-8 py-4 bg-[#f24c21] hover:bg-black text-white rounded-lg font-bold text-lg hover:shadow-2xl transition-all">
                    <i class="fas fa-play mr-2"></i>
                    Démarrer le test
                </button>
            </div>

            {{-- QUESTIONS --}}
            <div x-show="testStarted" x-cloak>
                <form @submit.prevent="submitTest()">

                    @foreach($test->categories as $categorie)
                        <div class="mb-8 p-6 bg-gray-50 rounded-xl border border-gray-200">
                            <h3 class="text-2xl font-bold text-[#f24c21] mb-4 flex items-center gap-2">
                                <i class="fas fa-folder-open"></i>
                                {{ $categorie->nom }}
                            </h3>

                            @foreach($categorie->questions as $question)
                                <div class="mb-6 p-4 bg-white rounded-lg shadow-sm border border-gray-100">
                                    <p class="font-semibold text-gray-900 mb-4 text-base">
                                        {{ $loop->parent->index + 1 }}.{{ $loop->index + 1 }}. {{ $question->libelle }}
                                    </p>

                                    @if($question->type === 'qcm_multiple')
                                        <p class="text-xs font-semibold text-[#f24c21] mb-2"><i class="fas fa-check-square mr-1"></i>Plusieurs réponses possibles</p>
                                    @endif
                                    <div class="space-y-2">
                                        @foreach($question->reponses as $reponse)
                                            <label class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg hover:bg-orange-50 cursor-pointer transition border border-transparent hover:border-[#f24c21]">
                                                <input type="{{ $question->type === 'qcm_multiple' ? 'checkbox' : 'radio' }}"
                                                       name="question_{{ $question->id }}{{ $question->type === 'qcm_multiple' ? '[]' : '' }}"
                                                       value="{{ $reponse->id }}"
                                                       x-model="reponses[{{ $question->id }}]"
                                                       class="w-5 h-5 text-[#f24c21] focus:ring-2 focus:ring-[#f24c21] cursor-pointer accent-[#f24c21]">
                                                <span class="text-gray-900 text-base flex-1">{{ $reponse->libelle }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endforeach

                    {{-- BOUTON SOUMISSION --}}
                    <div class="flex justify-center mt-8">
                        <button type="submit"
                                :disabled="isSubmitting"
                                class="px-8 py-4 bg-black text-white rounded-lg font-bold text-lg hover:bg-gray-800 transition-all disabled:opacity-50 disabled:cursor-not-allowed">
                            <i class="fas fa-check-circle mr-2"></i>
                            <span x-text="isSubmitting ? 'Soumission en cours...' : 'Soumettre le test'"></span>
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>

</div>

<script>
function testPassageApp() {
    return {
        /* -------------------- DONNÉES -------------------- */
        testId: {{ $test->id }},
        testStarted: {{ $passage ? 'true' : 'false' }},
        passageId: {{ $passage->id ?? 'null' }},
        dureeMinutes: {{ $test->duree_minutes }},
        tempsRestantSecondes: 0,
        timerInterval: null,
        isSubmitting: false,

        // Questions à choix multiple : un tableau (cases à cocher) ; les autres : un seul id
        reponses: Object.assign({}, @json($test->categories->flatMap->questions->where('type', 'qcm_multiple')->mapWithKeys(fn ($q) => [$q->id => []]))),
        totalQuestions: {{ $test->categories->sum(fn($cat) => $cat->questions->count()) }},

        /* -------------------- PROTECTION ANTI-TRICHE -------------------- */
        showWarning: false,
        warningCount: 0,
        maxWarnings: 3,

        /* -------------------- RÉSULTAT -------------------- */
        showResultModal: false,
        testResult: {
            score: 0
        },

        /* -------------------- INITIALISATION -------------------- */
        init() {
            // Ajouter les event listeners
            this.setupAntiCheat();

            @if($passage)
                // Si un passage existe, calculer le temps restant
                const debut = new Date('{{ $passage->debut }}');
                const maintenant = new Date();
                const tempsEcoule = Math.floor((maintenant - debut) / 1000);
                const tempsTotalSecondes = this.dureeMinutes * 60;
                this.tempsRestantSecondes = Math.max(0, tempsTotalSecondes - tempsEcoule);

                if (this.tempsRestantSecondes > 0) {
                    this.startTimer();
                } else {
                    this.autoSubmit();
                }
            @endif
        },

        /* -------------------- TIMER -------------------- */
        get tempsRestantMinutes() {
            return Math.floor(this.tempsRestantSecondes / 60);
        },

        formatTime() {
            const minutes = Math.floor(this.tempsRestantSecondes / 60);
            const secondes = this.tempsRestantSecondes % 60;
            return `${minutes.toString().padStart(2, '0')}:${secondes.toString().padStart(2, '0')}`;
        },

        startTimer() {
            this.timerInterval = setInterval(() => {
                this.tempsRestantSecondes--;

                if (this.tempsRestantSecondes <= 0) {
                    clearInterval(this.timerInterval);
                    this.autoSubmit();
                }
            }, 1000);
        },

        /* -------------------- DÉMARRAGE TEST -------------------- */
        async startTest() {
            try {
                const response = await fetch(`/auditeur/test/${this.testId}/start`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });

                const data = await response.json();

                if (data.success) {
                    this.passageId = data.passage_id;
                    this.tempsRestantSecondes = this.dureeMinutes * 60;
                    this.testStarted = true;
                    this.startTimer();
                } else {
                    alert('Erreur lors du démarrage du test: ' + data.message);
                }
            } catch (error) {
                console.error('Erreur:', error);
                alert('Erreur lors du démarrage du test');
            }
        },

        /* -------------------- SOUMISSION TEST -------------------- */
        async submitTest() {
            if (this.isSubmitting) return;

            // Vérifier que toutes les questions ont une réponse
            const repondues = Object.values(this.reponses)
                .filter(v => Array.isArray(v) ? v.length > 0 : (v !== null && v !== ''))
                .length;
            const questionsNonRepondues = this.totalQuestions - repondues;

            if (questionsNonRepondues > 0) {
                if (!confirm(`Attention: ${questionsNonRepondues} question(s) non répondue(s). Voulez-vous vraiment soumettre?`)) {
                    return;
                }
            }

            this.isSubmitting = true;
            clearInterval(this.timerInterval);

            try {
                const response = await fetch(`/auditeur/passage/${this.passageId}/submit`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        reponses: this.reponses
                    })
                });

                const data = await response.json();

                if (data.success) {
                    this.testResult.score = data.score;
                    this.showResultModal = true;
                } else {
                    alert('Erreur lors de la soumission: ' + data.message);
                    this.isSubmitting = false;
                }
            } catch (error) {
                console.error('Erreur:', error);
                alert('Erreur lors de la soumission du test');
                this.isSubmitting = false;
            }
        },

        async autoSubmit() {
            alert('Le temps est écoulé! Le test va être soumis automatiquement.');
            await this.submitTest();
        },

        /* -------------------- PROTECTION ANTI-TRICHE -------------------- */
        setupAntiCheat() {
            // Détection de changement d'onglet/fenêtre
            document.addEventListener('visibilitychange', () => {
                if (this.testStarted && document.hidden) {
                    this.handleCheatAttempt();
                }
            });

            // Détection de perte de focus
            window.addEventListener('blur', () => {
                if (this.testStarted) {
                    this.handleCheatAttempt();
                }
            });

            // Empêcher de quitter la page
            window.addEventListener('beforeunload', (e) => {
                if (this.testStarted && !this.isSubmitting) {
                    e.preventDefault();
                    e.returnValue = 'Attention: cette action mettra fin au test et le validera. Voulez-vous continuer?';
                    return e.returnValue;
                }
            });

            // Désactiver clic droit
            document.addEventListener('contextmenu', (e) => {
                if (this.testStarted) {
                    e.preventDefault();
                }
            });

            // Désactiver certains raccourcis clavier
            document.addEventListener('keydown', (e) => {
                if (this.testStarted) {
                    // Ctrl+C, Ctrl+V, Ctrl+A, F12, etc.
                    if ((e.ctrlKey && (e.key === 'c' || e.key === 'v' || e.key === 'a')) || e.key === 'F12') {
                        e.preventDefault();
                    }
                }
            });
        },

        handleCheatAttempt() {
            this.warningCount++;
            this.showWarning = true;

            if (this.warningCount >= this.maxWarnings) {
                alert('Vous avez dépassé le nombre de tentatives autorisées. Le test va être soumis automatiquement.');
                this.submitTest();
            }
        },

        closeWarning() {
            this.showWarning = false;
        },

        /* -------------------- REDIRECTION -------------------- */
        redirectToTests() {
            window.location.href = '{{ route("auditeur.test") }}';
        }
    }
}
</script>

<style>
[x-cloak] { display: none !important; }

/* Empêcher la sélection de texte */
.no-select {
    -webkit-user-select: none;
    -moz-user-select: none;
    -ms-user-select: none;
    user-select: none;
}
</style>

@endsection
