@extends('dashboard.layouts.dashboard')

@section('title', 'Mon Profil')

@section('content')

<div class="container mt-2">
    <div class="row justify-content-center">
        <div class="col-md-5">

            {{-- CARTE PRINCIPALE COMPACTE --}}
            <div class="card shadow-lg border-0 rounded-2 overflow-hidden">

                {{-- EN-TÊTE COLORÉ RÉDUIT --}}
                <div class="bg-gradient-to-r from-[#b31c79] via-[#9c1863] to-[#7e3160] px-3 py-2">
                    <div class="d-flex align-items-center gap-2">
                        <div class="bg-white/20 backdrop-blur-sm rounded-full p-1">
                            <i class="fas fa-key text-white text-sm"></i>
                        </div>
                        <div>
                            <h5 class="text-white mb-0 fw-bold" style="font-size: 0.9rem;">Changer mot de passe</h5>
                            <p class="text-white/80 mb-0" style="font-size: 0.65rem;">Sécurisez votre compte</p>
                        </div>
                    </div>
                </div>

                {{-- CORPS DU FORMULAIRE COMPACT --}}
                <div class="p-3">

                    {{-- SUCCESS MESSAGE --}}
                    @if(session('success'))
                        <div class="alert alert-success border-0 rounded-2 mb-3 py-1 px-2" style="background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); font-size: 0.75rem;">
                            <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
                        </div>
                    @endif

                    {{-- ERROR MESSAGE --}}
                    @if($errors->any())
                        <div class="alert alert-danger border-0 rounded-2 mb-3 py-1 px-2" style="font-size: 0.7rem;">
                            <ul class="mb-0 ps-3">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('profil.password.update') }}">
                        @csrf

                        {{-- NOUVEAU MOT DE PASSE --}}
                        <div class="mb-2">
                            <label class="form-label fw-semibold mb-1" style="font-size: 0.75rem;">
                                <i class="fas fa-lock me-1 text-[#b31c79]"></i> Nouveau mot de passe
                            </label>
                            <input type="password"
                                   name="password"
                                   id="password"
                                   class="form-control border rounded-2 py-1"
                                   style="font-size: 0.75rem; border-color: #e5e7eb; padding: 0.25rem 0.5rem;"
                                   onfocus="this.style.borderColor='#b31c79'"
                                   onblur="this.style.borderColor='#e5e7eb'"
                                   required>
                        </div>

                        {{-- INDICATEUR DE FORCE COMPACT --}}
                        <div class="mb-2 p-2 rounded-2" style="background: #f9fafb;">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <small class="text-muted" style="font-size: 0.65rem;">Force du mot de passe</small>
                                <small id="strength-text" class="fw-bold" style="font-size: 0.65rem;">—</small>
                            </div>
                            <div class="progress rounded-pill mb-2" style="height: 4px; background: #e5e7eb;">
                                <div id="strength-bar" class="progress-bar rounded-pill" style="width: 0%; transition: all 0.3s;"></div>
                            </div>

                            <ul class="list-unstyled mb-0" style="display: grid; grid-template-columns: 1fr 1fr; gap: 3px; font-size: 0.6rem;">
                                <li id="rule-length" class="text-muted">
                                    <i class="fas fa-circle me-1" style="font-size: 5px;"></i> 6+ caractères
                                </li>
                                <li id="rule-upper" class="text-muted">
                                    <i class="fas fa-circle me-1" style="font-size: 5px;"></i> Majuscule
                                </li>
                                <li id="rule-number" class="text-muted">
                                    <i class="fas fa-circle me-1" style="font-size: 5px;"></i> Chiffre
                                </li>
                                <li id="rule-special" class="text-muted">
                                    <i class="fas fa-circle me-1" style="font-size: 5px;"></i> Caractère spécial
                                </li>
                            </ul>
                        </div>

                        {{-- CONFIRMATION --}}
                        <div class="mb-2">
                            <label class="form-label fw-semibold mb-1" style="font-size: 0.75rem;">
                                <i class="fas fa-check-circle me-1 text-[#b31c79]"></i> Confirmer
                            </label>
                            <input type="password"
                                   name="password_confirmation"
                                   class="form-control border rounded-2 py-1"
                                   style="font-size: 0.75rem; border-color: #e5e7eb; padding: 0.25rem 0.5rem;"
                                   required>
                        </div>

                        {{-- BOUTON COMPACT --}}
                        <button class="btn w-100 py-1 fw-semibold text-white border-0 rounded-2 mb-3"
                                style="background: linear-gradient(135deg, #b31c79 0%, #7e3160 100%); font-size: 0.75rem; transition: all 0.2s;"
                                onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 12px rgba(179,28,121,0.3)';"
                                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                            <i class="fas fa-sync-alt me-1"></i> Mettre à jour
                        </button>

                    </form>

                    <hr class="my-2" style="background: linear-gradient(90deg, transparent, #b31c79, #7e3160, transparent); height: 1px;">

                    {{-- STATISTIQUES COMPACTES --}}
                    <div>
                        <h6 class="fw-bold mb-2" style="font-size: 0.7rem;">
                            <i class="fas fa-chart-line me-1 text-[#b31c79]"></i> Statistiques
                        </h6>
                        <div class="d-flex justify-content-between align-items-center p-2 rounded-2 mb-1" style="background: #f9fafb;">
                            <div style="font-size: 0.7rem;">
                                <i class="fas fa-history text-[#b31c79] me-1"></i>
                                <span class="text-muted">Modifications :</span>
                            </div>
                            <strong style="font-size: 0.8rem;">{{ auth()->user()->password_changed_count ?? 0 }}</strong>
                        </div>
                        <div class="d-flex justify-content-between align-items-center p-2 rounded-2" style="background: #f9fafb;">
                            <div style="font-size: 0.7rem;">
                                <i class="fas fa-calendar-alt text-[#b31c79] me-1"></i>
                                <span class="text-muted">Dernière modif :</span>
                            </div>
                            <strong style="font-size: 0.7rem;">{{ auth()->user()->password_changed_at ?? 'Jamais' }}</strong>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

{{-- SCRIPT POUR LA FORCE DU MOT DE PASSE --}}
<script>
const password = document.getElementById('password');
const bar = document.getElementById('strength-bar');
const text = document.getElementById('strength-text');

const ruleLength = document.getElementById('rule-length');
const ruleUpper = document.getElementById('rule-upper');
const ruleNumber = document.getElementById('rule-number');
const ruleSpecial = document.getElementById('rule-special');

function updateStrength() {
    let val = password.value;
    let score = 0;

    const hasLength = val.length >= 6;
    const hasUpper = /[A-Z]/.test(val);
    const hasNumber = /[0-9]/.test(val);
    const hasSpecial = /[^A-Za-z0-9]/.test(val);

    ruleLength.style.color = hasLength ? '#10b981' : '#ef4444';
    ruleUpper.style.color = hasUpper ? '#10b981' : '#ef4444';
    ruleNumber.style.color = hasNumber ? '#10b981' : '#ef4444';
    ruleSpecial.style.color = hasSpecial ? '#10b981' : '#ef4444';

    if (hasLength) score++;
    if (hasUpper) score++;
    if (hasNumber) score++;
    if (hasSpecial) score++;

    let percent = (score / 4) * 100;
    bar.style.width = percent + "%";

    if (percent <= 25) {
        bar.className = "progress-bar rounded-pill bg-danger";
        text.innerHTML = "⚠️ Faible";
        text.style.color = "#ef4444";
    } else if (percent <= 50) {
        bar.className = "progress-bar rounded-pill bg-warning";
        text.innerHTML = "🟠 Moyen";
        text.style.color = "#f59e0b";
    } else if (percent <= 75) {
        bar.className = "progress-bar rounded-pill bg-info";
        text.innerHTML = "🔵 Bon";
        text.style.color = "#3b82f6";
    } else {
        bar.className = "progress-bar rounded-pill bg-success";
        text.innerHTML = "🟢 Fort";
        text.style.color = "#10b981";
    }
}

password.addEventListener('input', updateStrength);
updateStrength();
</script>

<style>
.form-control:focus {
    border-color: #b31c79 !important;
    box-shadow: 0 0 0 2px rgba(179, 28, 121, 0.1) !important;
    outline: none;
}
.form-control {
    font-size: 0.75rem;
    padding: 0.25rem 0.5rem;
}
</style>

@endsection