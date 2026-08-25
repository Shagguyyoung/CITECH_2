@extends('citech.layouts.app')
@section('title', 'Vérification — Ancien auditeur')

@push('meta')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endpush

@php
    // Générer le token pour la classe EDE (Doctorat) côté serveur
    $tokenDoctorat = '';
    if (!empty($classe_id)) {
        $tokenDoctorat = base_convert(crc32($classe_id), 10, 36);
    }
@endphp

@section('content')
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">

<style>
    *, *::before, *::after { box-sizing: border-box; }

    :root {
        --brand: #f24c21;
        --brand-dark: #c93a15;
        --brand-light: #fff4f1;
        --brand-muted: #fde0d8;
        --text: #1a1a1a;
        --text-muted: #6b7280;
        --text-faint: #9ca3af;
        --border: #e5e7eb;
        --surface: #ffffff;
        --surface-alt: #f9fafb;
        --success: #059669;
        --success-bg: #ecfdf5;
        --success-border: #a7f3d0;
        --danger: #dc2626;
        --danger-bg: #fef2f2;
        --danger-border: #fca5a5;
        --warn-bg: #fffbeb;
        --warn-border: #fde68a;
        --warn-text: #92400e;
        --radius: 14px;
        --radius-sm: 8px;
        --shadow: 0 1px 3px rgba(0,0,0,.07), 0 8px 24px rgba(0,0,0,.06);
    }

    body { margin: 0; font-family: 'DM Sans', sans-serif; background: #f24c21; min-height: 100vh; }

    .page-wrap {
        min-height: 100vh;
        display: flex;
        align-items: flex-start;
        justify-content: center;
        padding: 3rem 1rem;
    }

    .card {
        background: var(--surface);
        border-radius: 24px;
        box-shadow: var(--shadow);
        width: 100%;
        max-width: 560px;
        overflow: hidden;
    }

    /* ── En-tête ── */
    .card-header {
        background: var(--brand);
        padding: 2rem 2rem 1.5rem;
        color: #fff;
        position: relative;
        overflow: hidden;
    }
    .card-header::before {
        content: '';
        position: absolute;
        top: -40px; right: -40px;
        width: 180px; height: 180px;
        border-radius: 50%;
        background: rgba(255,255,255,.08);
    }
    .card-header::after {
        content: '';
        position: absolute;
        bottom: -20px; left: 40px;
        width: 80px; height: 80px;
        border-radius: 50%;
        background: rgba(255,255,255,.06);
    }
    .header-icon {
        width: 48px; height: 48px;
        background: rgba(255,255,255,.2);
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        margin-bottom: 1rem;
        position: relative; z-index: 1;
    }
    .header-icon svg { width: 24px; height: 24px; stroke: #fff; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }
    .card-header h1 { margin: 0 0 .35rem; font-size: 1.35rem; font-weight: 600; position: relative; z-index: 1; }
    .card-header p  { margin: 0; font-size: .9rem; opacity: .85; position: relative; z-index: 1; }

    /* ── Stepper ── */
    .stepper { display: flex; align-items: flex-start; padding: 1.5rem 2rem 0; }
    .step-item {
        display: flex; flex-direction: column; align-items: center;
        gap: 6px; flex: 1; position: relative;
    }
    .step-item:not(:last-child)::after {
        content: '';
        position: absolute;
        top: 16px;
        left: calc(50% + 16px);
        right: calc(-50% + 16px);
        height: 2px;
        background: var(--border);
        transition: background .4s;
    }
    .step-item.done:not(:last-child)::after { background: var(--success); }
    .step-bubble {
        width: 32px; height: 32px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: .8rem; font-weight: 600;
        transition: all .3s;
        background: var(--surface-alt);
        border: 2px solid var(--border);
        color: var(--text-muted);
    }
    .step-item.active .step-bubble { background: var(--brand); border-color: var(--brand); color: #fff; }
    .step-item.done  .step-bubble  { background: var(--success); border-color: var(--success); color: #fff; }
    .step-label { font-size: .72rem; color: var(--text-faint); text-align: center; white-space: nowrap; }
    .step-item.active .step-label { color: var(--brand); font-weight: 500; }
    .step-item.done   .step-label { color: var(--success); }

    /* ── Corps ── */
    .card-body { padding: 1.75rem 2rem 2rem; }
    .panel { display: none; animation: fadeUp .3s ease; }
    .panel.active { display: block; }
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(10px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .section-title { font-size: 1rem; font-weight: 600; color: var(--text); margin: 0 0 .35rem; }
    .section-sub   { font-size: .85rem; color: var(--text-muted); margin: 0 0 .5rem; }

    /* ── Choix ── */
    .choice-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-top: 1.25rem; }
    .choice-card {
        border: 2px solid var(--border);
        border-radius: var(--radius);
        padding: 1.25rem 1rem;
        cursor: pointer;
        text-align: center;
        transition: all .2s;
        background: var(--surface);
        user-select: none;
    }
    .choice-card:hover   { border-color: var(--brand-muted); background: var(--brand-light); }
    .choice-card.selected { border-color: var(--brand);      background: var(--brand-light); }
    .choice-icon {
        width: 48px; height: 48px;
        border-radius: 12px;
        margin: 0 auto 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 22px;
        background: var(--surface-alt);
        transition: background .2s;
    }
    .choice-card.selected .choice-icon { background: var(--brand-muted); }
    .choice-title { font-weight: 600; font-size: .95rem; color: var(--text); }
    .choice-sub   { font-size: .78rem; color: var(--text-muted); margin-top: 4px; }

    /* ── Champ matricule ── */
    .field { margin-top: 1.25rem; }
    .field label {
        display: block;
        font-size: .82rem; font-weight: 600;
        color: var(--text);
        letter-spacing: .03em;
        text-transform: uppercase;
        margin-bottom: 8px;
    }
    .input-shell { position: relative; }
    .prefix {
        position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
        font-family: 'DM Mono', monospace;
        font-size: .85rem; color: var(--text-faint);
        pointer-events: none; transition: color .2s;
    }
    .mat-field {
        width: 100%;
        padding: 13px 14px 13px 30px;
        border: 2px solid var(--border);
        border-radius: var(--radius-sm);
        font-size: 1rem;
        font-family: 'DM Mono', monospace;
        font-weight: 500;
        letter-spacing: .04em;
        color: var(--text);
        background: var(--surface);
        transition: border-color .2s, box-shadow .2s;
        outline: none;
        text-transform: uppercase;
    }
    .mat-field:focus      { border-color: var(--brand);   box-shadow: 0 0 0 4px rgba(242,76,33,.1); }
    .mat-field.is-valid   { border-color: var(--success); }
    .mat-field.is-invalid { border-color: var(--danger);  }
    .input-shell:focus-within .prefix { color: var(--brand); }

    /* ── Spinner ── */
    .spin-wrap { display: flex; align-items: center; gap: 8px; padding: 6px 0; font-size: .85rem; color: var(--text-muted); }
    .spinner {
        width: 16px; height: 16px;
        border: 2px solid rgba(242,76,33,.25);
        border-top-color: var(--brand);
        border-radius: 50%;
        animation: spin .7s linear infinite;
        flex-shrink: 0;
    }
    @keyframes spin { to { transform: rotate(360deg); } }

    /* ── Carte auditeur trouvé ── */
    .found-card {
        margin-top: 14px; padding: 14px 16px;
        border-radius: var(--radius-sm);
        background: var(--success-bg);
        border: 1.5px solid var(--success-border);
        display: flex; align-items: center; gap: 14px;
        animation: fadeUp .25s ease;
    }
    .avatar-circle {
        width: 44px; height: 44px;
        border-radius: 50%;
        background: var(--success); color: #fff;
        display: flex; align-items: center; justify-content: center;
        font-weight: 600; font-size: .9rem;
        flex-shrink: 0;
    }
    .found-name { font-weight: 600; font-size: .95rem; color: var(--text); }
    .found-mat  { font-size: .78rem; color: var(--text-muted); font-family: 'DM Mono', monospace; margin-top: 2px; }

    /* ── Messages ── */
    .msg {
        display: flex; align-items: flex-start; gap: 10px;
        padding: 12px 14px;
        border-radius: var(--radius-sm);
        font-size: .85rem;
        margin-top: 10px;
        animation: fadeUp .2s ease;
    }
    .msg svg     { width: 18px; height: 18px; flex-shrink: 0; margin-top: 1px; }
    .msg.danger  { background: var(--danger-bg);  border: 1px solid var(--danger-border);  color: var(--danger);    }
    .msg.warning { background: var(--warn-bg);    border: 1px solid var(--warn-border);    color: var(--warn-text); }
    .msg strong  { display: block; font-weight: 600; margin-bottom: 2px; }

    /* ── Badge éligibilité ── */
    .elig-badge {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 5px 12px; border-radius: 99px;
        font-size: .78rem; font-weight: 600;
        margin-top: 10px;
    }
    .elig-badge.ok  { background: var(--success-bg); color: var(--success); border: 1px solid var(--success-border); }
    .elig-badge.nok { background: var(--danger-bg);  color: var(--danger);  border: 1px solid var(--danger-border);  }
    .elig-badge svg { width: 14px; height: 14px; }

    /* ── Boutons ── */
    .btn {
        display: block; width: 100%;
        padding: 14px;
        border-radius: var(--radius-sm);
        border: none; cursor: pointer;
        font-family: 'DM Sans', sans-serif;
        font-size: .95rem; font-weight: 600;
        transition: all .2s; text-align: center;
    }
    .btn-primary { background: var(--brand); color: #fff; }
    .btn-primary:hover:not(:disabled) { background: var(--brand-dark); }
    .btn-primary:disabled { opacity: .55; cursor: not-allowed; }
    .btn-ghost {
        background: var(--surface-alt); color: var(--text-muted);
        border: 1.5px solid var(--border);
    }
    .btn-ghost:hover { background: var(--border); color: var(--text); }
    .btn-row { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 1rem; }
    .btn-row .btn { margin-top: 0; }

    /* ── Récapitulatif étape 3 ── */
    .confirm-summary {
        background: var(--surface-alt);
        border: 1.5px solid var(--border);
        border-radius: var(--radius);
        padding: 1.25rem;
        margin-bottom: 1.25rem;
    }
    .confirm-row { display: flex; justify-content: space-between; align-items: center; padding: 6px 0; font-size: .88rem; }
    .confirm-row:not(:last-child) { border-bottom: 1px solid var(--border); }
    .confirm-row span:first-child { color: var(--text-muted); }
    .confirm-row span:last-child  { font-weight: 600; color: var(--text); font-family: 'DM Mono', monospace; }

    /* ── Écran succès ── */
    .success-screen { text-align: center; padding: 1rem 0; }
    .success-icon {
        width: 72px; height: 72px;
        background: var(--success-bg);
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 1.25rem;
    }
    .success-icon svg { width: 36px; height: 36px; stroke: var(--success); fill: none; stroke-width: 2.5; stroke-linecap: round; stroke-linejoin: round; }
    .success-screen h2 { font-size: 1.2rem; font-weight: 600; margin: 0 0 .5rem; }
    .success-screen p  { color: var(--text-muted); font-size: .9rem; margin: 0 0 1rem; }
    .new-mat-pill {
        display: inline-block;
        background: var(--brand-light);
        border: 2px solid var(--brand-muted);
        border-radius: 99px;
        padding: 8px 20px;
        font-family: 'DM Mono', monospace;
        font-size: 1.1rem; font-weight: 600;
        color: var(--brand);
        letter-spacing: .08em;
        margin-bottom: 1.5rem;
    }

    .hidden { display: none !important; }

    @media (max-width: 480px) {
        .card-header, .card-body { padding-left: 1.25rem; padding-right: 1.25rem; }
        .stepper { padding-left: 1.25rem; padding-right: 1.25rem; }
        .step-label { font-size: .65rem; }
        .choice-grid { grid-template-columns: 1fr 1fr; }
    }
</style>

<div class="page-wrap">
<div class="card">

    {{-- ── En-tête ── --}}
   <div class="card-header text-center">
    <div class="header-icon">
        <svg viewBox="0 0 24 24">
            <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/>
            <rect x="9" y="3" width="6" height="4" rx="2"/>
            <path d="m9 12 2 2 4-4"/>
        </svg>
    </div>
    <h1>Vérification d'identité</h1>
</div>

    {{-- ── Stepper ── --}}
    <div class="stepper">
        <div class="step-item active" id="s1">
            <div class="step-bubble">1</div>
            <span class="step-label">Statut</span>
        </div>
        <div class="step-item" id="s2">
            <div class="step-bubble">2</div>
            <span class="step-label">Identifiant</span>
        </div>
        <div class="step-item" id="s3">
            <div class="step-bubble">3</div>
            <span class="step-label">Confirmation</span>
        </div>
    </div>

    {{-- ── Corps ── --}}
    <div class="card-body">

        {{-- ══ ÉTAPE 1 : Statut ══ --}}
        <div class="panel active" id="panel1">
            <p class="section-title">Etes-vous un diplomé MSC d'EM Lyon ou de ISM Paris ?</p>
            

            <div class="choice-grid">
                <div class="choice-card" id="cardOui" onclick="selectChoice('oui')">
                    <div class="choice-icon">🎓</div>
                    <div class="choice-title">Oui</div>
                    
                </div>
                <div class="choice-card" id="cardNon" onclick="selectChoice('non')">
                    <div class="choice-icon">✨</div>
                    <div class="choice-title">Non</div>
                   
                </div>
            </div>

            <div id="btnNouveauWrap" class="hidden" style="margin-top:1.25rem;">
                <button class="btn btn-primary" onclick="goNouvelAuditeur()">
                    Accéder au formulaire d'inscription →
                </button>
            </div>
            <div id="btnContinuerWrap" class="hidden" style="margin-top:1.25rem;">
                <button class="btn btn-primary" onclick="goToStep2()">
                    Continuer vers la vérification →
                </button>
            </div>
        </div>

        {{-- ══ ÉTAPE 2 : Matricule ══ --}}
        <div class="panel" id="panel2">
            <p class="section-title">Entrez votre Identifiant</p>
            <p class="section-sub">Votre identifiant de EME 2</p>

            <div class="field">
                <label for="matriculeInput"> Identifiant EME 2 <span style="color:var(--brand)">*</span></label>
                <div class="input-shell">
                    
                    <input type="text"
                           id="matriculeInput"
                           class="mat-field"
                           
                           autocomplete="off"
                           maxlength="30">
                </div>
            </div>

            {{-- Spinner de recherche --}}
            <div id="searchSpinner" class="spin-wrap hidden">
                <div class="spinner"></div>
                Recherche en cours…
            </div>

            {{-- Carte auditeur trouvé --}}
            <div id="foundCard" class="found-card hidden">
                <div class="avatar-circle" id="foundAvatar">??</div>
                <div>
                    <div class="found-name" id="foundName">—</div>
                    <div class="found-mat"  id="foundMat">—</div>
                    <div id="eligBadge"></div>
                </div>
            </div>

            {{-- Messages d'état --}}
            <div id="notFoundMsg" class="msg danger hidden">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="15" y1="9"  x2="9"  y2="15"/>
                    <line x1="9"  y1="9"  x2="15" y2="15"/>
                </svg>
                <div><strong>Identifiant introuvable</strong>Cet Identifiant n'existe pas dans notre système.</div>
            </div>

            <div id="notEligMsg" class="msg warning hidden">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                    <line x1="12" y1="9"  x2="12"   y2="13"/>
                    <line x1="12" y1="17" x2="12.01" y2="17"/>
                </svg>
                <div><strong>Non éligible</strong>Vous n'êtes pas éligible pour la formation EDE. Veuillez contacter l'administration.</div>
            </div>

            <div id="errorMsg" class="msg danger hidden">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="8"  x2="12"   y2="12"/>
                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
                <div><strong>Erreur serveur</strong><span id="errorText">Veuillez réessayer.</span></div>
            </div>

            {{-- Champs cachés --}}
            <input type="hidden" id="auditeur_id" value="">
            <input type="hidden" id="classe_id"   value="{{ $classe_id ?? '' }}">

            <div style="margin-top:1.5rem; display:flex; gap:10px;">
                <button class="btn btn-ghost" style="width:auto;padding:12px 20px;" onclick="goToStep1()">
                    ← Retour
                </button>
                <button class="btn btn-primary" id="btnContinuer2" style="flex:1;" disabled onclick="goToStep3()">
                    Continuer →
                </button>
            </div>
        </div>

        {{-- ══ ÉTAPE 3 : Confirmation ══ --}}
        <div class="panel" id="panel3">

            {{-- Vue confirmation --}}
            <div id="confirmView">
                <p class="section-title">Confirmer votre inscription</p>
                <p class="section-sub">Vérifiez vos informations avant de valider.</p>

                <div class="confirm-summary">
                    <div class="confirm-row">
                        <span>Nom complet</span>
                        <span id="confName">—</span>
                    </div>
                    <div class="confirm-row">
                        <span>Identifiant EME 2</span>
                        <span id="confMat">—</span>
                    </div>
                    
                    
                </div>

               

                <div id="confirmSpinWrap" class="spin-wrap hidden" style="margin-bottom:1rem;">
                    <div class="spinner"></div>
                    Traitement de votre inscription…
                </div>

                <div id="confirmErrorMsg" class="msg danger hidden" style="margin-bottom:1rem;">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="15" y1="9"  x2="9"  y2="15"/>
                        <line x1="9"  y1="9"  x2="15" y2="15"/>
                    </svg>
                    <div><strong>Erreur</strong><span id="confirmErrorText">—</span></div>
                </div>

                <div class="btn-row">
                    <button class="btn btn-ghost"   id="btnBack3"  onclick="goToStep2()">← Retour</button>
                    <button class="btn btn-primary" id="btnConfirm" onclick="confirmerInscription()">✓ Confirmer l'inscription</button>
                </div>
            </div>

            {{-- Vue succès --}}
            <div id="successView" class="success-screen hidden">
                <div class="success-icon">
                    <svg viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                </div>
                <h2>Inscription confirmée !</h2>
                <p>Votre Identifiant EDE est :</p>
                <div class="new-mat-pill" id="newMatricule">—</div>
                <p style="font-size:.82rem;color:var(--text-faint);margin-bottom:1.5rem;">
                    Un email de confirmation vous a été envoyé.
                </p>
                <a href="{{ route('index') }}" class="btn btn-primary">
    Aller à la connexion →
</a>
            </div>

        </div>
        {{-- /panel3 --}}

    </div>
    {{-- /card-body --}}

</div>
</div>

<script>
(function () {
    // Token généré côté serveur pour la classe EDE
    const TOKEN_DOCTORAT = '{{ $tokenDoctorat }}';

    /* ── CSRF ─────────────────────────────────────────────────────────────── */
    function getCsrf() {
        const meta = document.querySelector('meta[name="csrf-token"]');
        if (meta && meta.content) return meta.content;
        return '{{ csrf_token() }}';
    }

    /* ── État global ──────────────────────────────────────────────────────── */
    const S = {
        choix:        null,
        matricule:    null,
        auditeurNom:     '',
        auditeurPrenoms: '',
        auditeurId:   null,
        eligible:     false,
        redirectUrl:  '{{ route("login") }}'
    };

    let debounceTimer = null;
    const $ = id => document.getElementById(id);

    /* ── Stepper ──────────────────────────────────────────────────────────── */
    function setStep(n) {
        [1, 2, 3].forEach(i => {
            const si = $('s' + i);
            si.classList.remove('active', 'done');
            if      (i < n) si.classList.add('done');
            else if (i === n) si.classList.add('active');

            const p = $('panel' + i);
            p.classList.remove('active');
            if (i === n) p.classList.add('active');
        });
    }

    /* ── Étape 1 ──────────────────────────────────────────────────────────── */
    window.selectChoice = function (val) {
        S.choix = val;
        $('cardOui').classList.toggle('selected', val === 'oui');
        $('cardNon').classList.toggle('selected', val === 'non');
        $('btnNouveauWrap').classList.toggle('hidden', val !== 'non');
        $('btnContinuerWrap').classList.toggle('hidden', val !== 'oui');
    };

    window.goNouvelAuditeur = function () {
        if (TOKEN_DOCTORAT) {
            // Redirection vers l'inscription avec le token généré côté serveur
            window.location.href = '{{ url("/inscription") }}/' + TOKEN_DOCTORAT;
        } else {
            // Fallback : redirection vers l'accueil si pas de token
            window.location.href = '{{ route("accueil") }}';
        }
    };

    window.goToStep1 = function () { setStep(1); };

    window.goToStep2 = function () {
        setStep(2);
        setTimeout(() => $('matriculeInput').focus(), 80);
    };

    /* ── Étape 2 : recherche matricule ────────────────────────────────────── */
    function resetStep2() {
        ['foundCard', 'notFoundMsg', 'notEligMsg', 'errorMsg', 'searchSpinner']
            .forEach(id => $(id).classList.add('hidden'));
        $('matriculeInput').classList.remove('is-valid', 'is-invalid');
        $('btnContinuer2').disabled = true;
        S.eligible   = false;
        S.auditeurId = null;
    }

    $('matriculeInput').addEventListener('input', function () {
        clearTimeout(debounceTimer);
        resetStep2();
        const val = this.value.trim();
        if (val.length < 3) return;
        $('searchSpinner').classList.remove('hidden');
        debounceTimer = setTimeout(() => verifierMatricule(val), 600);
    });

    function verifierMatricule(mat) {
        fetch('{{ route("verification.check.matricule") }}', {
            method:  'POST',
            headers: {
                'Content-Type':     'application/json',
                'Accept':           'application/json',
                'X-CSRF-TOKEN':     getCsrf(),
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ matricule: mat })
        })
        .then(function (r) {
            if (r.status === 419) throw new Error('Session expirée (419). Veuillez recharger la page.');
            if (!r.ok)            throw new Error('Erreur HTTP ' + r.status);
            return r.json();
        })
        .then(function (data) {
            $('searchSpinner').classList.add('hidden');

            if (!data.success) {
                $('matriculeInput').classList.add('is-invalid');
                $('notFoundMsg').classList.remove('hidden');
                return;
            }

            /* Stocker les données auditeur */
            S.auditeurId      = data.auditeur_id;
            S.auditeurNom     = data.auditeur_nom;
            S.auditeurPrenoms = data.auditeur_prenoms;
            S.matricule       = mat;
            S.eligible        = data.eligible;

            /* Afficher la carte auditeur */
            const ini = ((data.auditeur_nom[0] || '') + (data.auditeur_prenoms[0] || '')).toUpperCase();
            $('foundAvatar').textContent = ini;
            $('foundName').textContent   = data.auditeur_nom + ' ' + data.auditeur_prenoms;
            $('foundMat').textContent    = mat;

            if (data.eligible) {
                $('eligBadge').innerHTML =
                    '<span class="elig-badge ok">'
                    + '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>'
                    + 'Éligible pour EDE</span>';
                $('matriculeInput').classList.add('is-valid');
                $('btnContinuer2').disabled = false;
            } else {
                $('eligBadge').innerHTML =
                    '<span class="elig-badge nok">'
                    + '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>'
                    + 'Non éligible</span>';
                $('matriculeInput').classList.add('is-invalid');
                $('notEligMsg').classList.remove('hidden');
            }

            $('auditeur_id').value = data.auditeur_id;
            $('foundCard').classList.remove('hidden');
        })
        .catch(function (err) {
            $('searchSpinner').classList.add('hidden');
            $('errorMsg').classList.remove('hidden');
            $('errorText').textContent = err.message;
            $('matriculeInput').classList.add('is-invalid');
        });
    }

    /* ── Étape 3 : confirmation ───────────────────────────────────────────── */
    window.goToStep3 = function () {
        if (!S.eligible) return;
        $('confName').textContent = S.auditeurNom + ' ' + S.auditeurPrenoms;
        $('confMat').textContent  = S.matricule;
        setStep(3);
    };

    window.confirmerInscription = function () {
        const classeId = $('classe_id').value;

        if (!classeId) {
            $('confirmErrorMsg').classList.remove('hidden');
            $('confirmErrorText').textContent = "Aucune classe associée. Contactez l'administration.";
            return;
        }

        $('btnConfirm').disabled = true;
        $('btnBack3').disabled   = true;
        $('confirmErrorMsg').classList.add('hidden');
        $('confirmSpinWrap').classList.remove('hidden');

        fetch('{{ route("verification.confirm.inscription") }}', {
            method:  'POST',
            headers: {
                'Content-Type':     'application/json',
                'Accept':           'application/json',
                'X-CSRF-TOKEN':     getCsrf(),
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ matricule: S.matricule, classe_id: classeId })
        })
        .then(function (r) {
            if (r.status === 419) throw new Error('Session expirée (419). Veuillez recharger la page.');
            if (!r.ok)            throw new Error('Erreur HTTP ' + r.status);
            return r.json();
        })
        .then(function (data) {
            $('confirmSpinWrap').classList.add('hidden');

            if (data.success) {
                S.redirectUrl = data.redirect_url || S.redirectUrl;
                $('newMatricule').textContent = data.nouveau_matricule;
                $('s3').classList.add('done');
                $('confirmView').classList.add('hidden');
                $('successView').classList.remove('hidden');
            } else {
                $('confirmErrorMsg').classList.remove('hidden');
                $('confirmErrorText').textContent = data.message || 'Une erreur est survenue.';
                $('btnConfirm').disabled = false;
                $('btnBack3').disabled   = false;
            }
        })
        .catch(function (err) {
            $('confirmSpinWrap').classList.add('hidden');
            $('confirmErrorMsg').classList.remove('hidden');
            $('confirmErrorText').textContent = err.message;
            $('btnConfirm').disabled = false;
            $('btnBack3').disabled   = false;
        });
    };

    window.redirectLogin = function () {
        window.location.href = S.redirectUrl;
    };

})();
</script>
@endsection
