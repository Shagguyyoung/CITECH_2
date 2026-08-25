@extends('citech.layouts.app')

@section('content')

@php
    $step      = session('reset_step', 1);
    $expiresAt = session('reset_expires_at', 0);
@endphp

<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap');

    /* ══════════════════════════════════════
       VARIABLES & BASE
    ══════════════════════════════════════ */
    :root {
        --orange:        #f24c21;
        --orange-dark:   #c93a12;
        --orange-light:  #fff0ec;
        --navy:          #0c2b4e;
        --navy-light:    #1a4a7a;
        --white:         #ffffff;
        --gray-50:       #f8f9fa;
        --gray-100:      #f0f2f5;
        --gray-300:      #d1d5db;
        --gray-500:      #6b7280;
        --text:          #1a2332;
        --radius-sm:     8px;
        --radius-md:     12px;
        --radius-lg:     16px;
        --radius-xl:     20px;
        --shadow-lg:     0 12px 40px rgba(0,0,0,0.14);
        --shadow-orange: 0 4px 20px rgba(242,76,33,0.25);
    }

    * { box-sizing: border-box; }

    .rp-body {
        font-family: 'Outfit', sans-serif;
        min-height: 100vh;
        background: var(--gray-100);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 24px 16px;
    }

    /* ── Bande d'en-tête orange ── */
    .rp-header {
        width: 100%;
        max-width: 520px;
        background: var(--orange);
        border-radius: var(--radius-lg) var(--radius-lg) 0 0;
        padding: 14px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .rp-header-logo {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        object-fit: cover;
        background: rgba(255,255,255,0.2);
    }
    .rp-header-title {
        color: #fff;
        font-size: 0.95rem;
        font-weight: 600;
        font-style: italic;
        text-align: center;
        flex: 1;
        padding: 0 12px;
    }

    /* ── Carte principale ── */
    .rp-card {
        width: 100%;
        max-width: 520px;
        background: var(--white);
        border: 2px solid var(--orange);
        border-top: none;
        border-radius: 0 0 var(--radius-xl) var(--radius-xl);
        padding: 36px 36px 32px;
        box-shadow: var(--shadow-lg);
    }

    /* ── Steps ── */
    .steps {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        margin-bottom: 28px;
    }
    .step-dot {
        width: 8px;
        height: 8px;
        border-radius: 100px;
        background: var(--gray-300);
        transition: all 0.35s cubic-bezier(.4,0,.2,1);
    }
    .step-dot.active { width: 28px; background: var(--orange); }
    .step-dot.done   { background: rgba(242,76,33,0.35); }

    /* ── Icône centrale ── */
    .rp-icon {
        width: 60px;
        height: 60px;
        background: var(--orange);
        border-radius: var(--radius-md);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        box-shadow: var(--shadow-orange);
    }
    .rp-icon.navy  { background: var(--navy);  box-shadow: 0 4px 20px rgba(12,43,78,0.3); }
    .rp-icon.green { background: #059669;      box-shadow: 0 4px 20px rgba(5,150,105,0.3); }

    /* ── Titres ── */
    .rp-title {
        color: var(--text);
        font-size: 1.5rem;
        font-weight: 700;
        text-align: center;
        margin-bottom: 6px;
        letter-spacing: -0.3px;
    }
    .rp-subtitle {
        color: var(--gray-500);
        font-size: 0.875rem;
        text-align: center;
        margin-bottom: 28px;
        line-height: 1.6;
    }

    /* ── Labels & inputs ── */
    .rp-label {
        display: block;
        color: var(--orange);
        font-size: 0.78rem;
        font-weight: 600;
        letter-spacing: 0.6px;
        text-transform: uppercase;
        margin-bottom: 7px;
    }
    .rp-input-icon-wrap { position: relative; }
    .rp-input-icon {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--gray-300);
        pointer-events: none;
    }
    .rp-input {
        width: 100%;
        border: 1.5px solid var(--gray-300);
        border-radius: var(--radius-md);
        padding: 11px 16px 11px 40px;
        font-size: 0.9rem;
        font-family: 'Outfit', sans-serif;
        color: var(--text);
        background: var(--white);
        transition: all 0.2s;
        outline: none;
    }
    .rp-input::placeholder { color: #b0b7c0; }
    .rp-input:focus {
        border-color: var(--orange);
        box-shadow: 0 0 0 3px rgba(242,76,33,0.12);
    }
    .rp-input.no-icon { padding-left: 16px; }

    /* ── Bouton principal ── */
    .btn-main {
        width: 100%;
        background: var(--orange);
        color: #fff;
        border: none;
        border-radius: var(--radius-md);
        padding: 13px 20px;
        font-size: 0.95rem;
        font-weight: 600;
        font-family: 'Outfit', sans-serif;
        cursor: pointer;
        transition: all 0.2s;
        margin-top: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        box-shadow: var(--shadow-orange);
        letter-spacing: 0.2px;
    }
    .btn-main:hover      { background: var(--orange-dark); transform: translateY(-1px); }
    .btn-main:active     { transform: translateY(0); }
    .btn-main:disabled   { opacity: 0.4; cursor: not-allowed; transform: none; }
    .btn-main.green-btn  { background: #059669; box-shadow: 0 4px 16px rgba(5,150,105,0.25); }
    .btn-main.green-btn:hover { background: #047857; }

    /* ── Bouton ghost ── */
    .btn-ghost {
        background: transparent;
        border: 1.5px solid var(--gray-300);
        color: var(--gray-500);
        border-radius: var(--radius-sm);
        padding: 9px 18px;
        font-size: 0.85rem;
        font-family: 'Outfit', sans-serif;
        cursor: pointer;
        transition: all 0.2s;
    }
    .btn-ghost:hover {
        border-color: var(--orange);
        color: var(--orange);
        background: var(--orange-light);
    }

    /* ── Alertes ── */
    .alert {
        border-radius: var(--radius-sm);
        padding: 11px 14px;
        font-size: 0.82rem;
        margin-bottom: 18px;
        display: flex;
        align-items: flex-start;
        gap: 9px;
        line-height: 1.5;
    }
    .alert svg { flex-shrink: 0; margin-top: 1px; }
    .alert-error   { background: #fff5f5; border: 1px solid #fecaca; color: #c0392b; }
    .alert-success { background: #f0fdf4; border: 1px solid #bbf7d0; color: #15803d; }

    /* ── Lien retour ── */
    .back-link {
        display: block;
        text-align: center;
        color: var(--gray-500);
        font-size: 0.8rem;
        margin-top: 18px;
        text-decoration: none;
        transition: color 0.2s;
    }
    .back-link:hover { color: var(--orange); }

    /* ── Badge comptes ── */
    .account-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: var(--orange-light);
        border: 1px solid rgba(242,76,33,0.25);
        border-radius: 100px;
        padding: 4px 14px;
        font-size: 0.75rem;
        font-weight: 600;
        color: var(--orange);
        margin: 0 auto 22px;
        width: fit-content;
    }

    /* ── Cartes de compte ── */
    .account-card {
        display: flex;
        align-items: center;
        gap: 13px;
        background: var(--gray-50);
        border: 2px solid var(--gray-100);
        border-radius: var(--radius-md);
        padding: 13px 16px;
        cursor: pointer;
        transition: all 0.2s;
        width: 100%;
        margin-bottom: 9px;
        position: relative;
    }
    .account-card input[type="radio"] { display: none; }
    .account-card:hover {
        border-color: rgba(242,76,33,0.4);
        background: var(--orange-light);
        transform: translateX(3px);
    }
    .account-card.selected {
        border-color: var(--orange);
        background: var(--orange-light);
        box-shadow: 0 0 0 3px rgba(242,76,33,0.1);
    }
    .account-avatar {
        width: 42px;
        height: 42px;
        min-width: 42px;
        border-radius: 10px;
        background: var(--navy);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.95rem;
        color: #fff;
        letter-spacing: 0.5px;
        transition: background 0.2s;
    }
    .account-card.selected .account-avatar { background: var(--orange); }
    .account-name {
        color: var(--text);
        font-size: 0.88rem;
        font-weight: 600;
        line-height: 1.3;
    }
    .account-mat {
        color: var(--gray-500);
        font-size: 0.72rem;
        margin-top: 2px;
        font-family: monospace;
        letter-spacing: 0.4px;
    }
    .account-check {
        margin-left: auto;
        width: 20px;
        height: 20px;
        min-width: 20px;
        border-radius: 50%;
        border: 2px solid var(--gray-300);
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
        flex-shrink: 0;
    }
    .account-card.selected .account-check {
        background: var(--orange);
        border-color: var(--orange);
    }

    /* ── OTP Inputs ── */
    .otp-wrapper {
        display: flex;
        gap: 8px;
        justify-content: center;
        margin: 6px 0 16px;
    }
    .otp-single {
        width: 50px;
        height: 58px;
        background: var(--gray-50);
        border: 2px solid var(--gray-300);
        border-radius: var(--radius-md);
        color: var(--text);
        font-size: 1.4rem;
        font-weight: 700;
        font-family: 'Outfit', monospace;
        text-align: center;
        text-transform: uppercase;
        outline: none;
        transition: all 0.2s;
        caret-color: var(--orange);
    }
    .otp-single:focus {
        border-color: var(--orange);
        background: var(--orange-light);
        box-shadow: 0 0 0 3px rgba(242,76,33,0.12);
        transform: scale(1.04);
    }
    .otp-single.filled {
        border-color: var(--orange);
        background: var(--orange-light);
        color: var(--orange-dark);
    }

    /* ── Countdown ── */
    .countdown-wrap {
        background: var(--gray-100);
        border-radius: 100px;
        height: 6px;
        overflow: hidden;
        margin: 14px 0 5px;
    }
    .countdown-bar {
        height: 100%;
        border-radius: 100px;
        background: var(--orange);
        transition: width 1s linear, background 1s;
    }
    .countdown-bar.warning { background: #f59e0b; }
    .countdown-bar.danger  { background: #ef4444; }
    .countdown-text {
        color: var(--gray-500);
        font-size: 0.78rem;
        text-align: center;
    }
    .countdown-text strong { color: var(--text); }
    .countdown-text.expired { color: #c0392b; font-weight: 500; }

    /* ── Password strength ── */
    .strength-bar-wrap {
        height: 4px;
        border-radius: 100px;
        background: var(--gray-100);
        overflow: hidden;
        margin-top: 8px;
    }
    .strength-bar {
        height: 100%;
        border-radius: 100px;
        width: 0;
        transition: all 0.3s;
    }
    .strength-text {
        font-size: 0.74rem;
        margin-top: 4px;
        color: var(--gray-500);
    }

    /* ── Password toggle ── */
    .pw-wrap { position: relative; }
    .pw-toggle {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        cursor: pointer;
        color: var(--gray-300);
        padding: 0;
        transition: color 0.2s;
    }
    .pw-toggle:hover { color: var(--orange); }
</style>

<div class="rp-body">

    {{-- ── Bande orange (même style que la page d'accueil) ── --}}
    <div class="rp-header">
        <img src="{{ asset('assets/upload/img/logo_1.jpeg') }}"
             class="rp-header-logo" alt="logo">
        <p class="rp-header-title">Réinitialisation du mot de passe</p>
        <img src="{{ asset('assets/upload/img/logo-1-remove.png') }}"
             class="rp-header-logo" alt="logo">
    </div>

    <div class="rp-card">

        {{-- Steps indicator --}}
        <div class="steps">
            @php
                $s1 = 'done'; $s2 = ''; $s3 = '';
                if ($step === 1 || $step === 'select') { $s1 = 'active'; }
                elseif ($step === 2) { $s2 = 'active'; }
                elseif ($step === 3) { $s2 = 'done'; $s3 = 'active'; }
            @endphp
            <div class="step-dot {{ $s1 }}"></div>
            <div class="step-dot {{ $s2 }}"></div>
            <div class="step-dot {{ $s3 }}"></div>
        </div>


        {{-- ══════════════════════════════════════════
             ÉTAPE 1 — Identifiant / Email
        ══════════════════════════════════════════ --}}
        @if($step === 1)

        <div class="rp-icon">
            <svg width="26" height="26" fill="none" viewBox="0 0 24 24">
                <path stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                      d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
            </svg>
        </div>

        <h1 class="rp-title">Mot de passe oublié ?</h1>
        <p class="rp-subtitle">Entrez votre matricule ou adresse email pour recevoir un code de vérification.</p>

        @if($errors->has('identifiant'))
            <div class="alert alert-error">
                <svg width="15" height="15" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-width="2" stroke-linecap="round"
                          d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                {{ $errors->first('identifiant') }}
            </div>
        @endif

        @if($errors->has('otp_expired'))
            <div class="alert alert-error">
                <svg width="15" height="15" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-width="2" stroke-linecap="round"
                          d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                {{ $errors->first('otp_expired') }}
            </div>
        @endif

        <form action="{{ route('reset.sendOtp') }}" method="POST">
            @csrf
            <div style="margin-bottom:20px">
                <label class="rp-label">Identifiant ou Email</label>
                <div class="rp-input-icon-wrap">
                    <span class="rp-input-icon">
                        <svg width="16" height="16" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                  d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </span>
                    <input type="text"
                           name="identifiant"
                           class="rp-input"
                           placeholder="Ex : AUD-2024-001 ou email@example.com"
                           value="{{ old('identifiant') }}"
                           autocomplete="off"
                           required>
                </div>
            </div>

            <button type="submit" class="btn-main">
                Recevoir le code
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                          stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                </svg>
            </button>
        </form>

        <a href="{{ route('index') }}" class="back-link">← Retour à la connexion</a>


        {{-- ══════════════════════════════════════════
             ÉTAPE SELECT — Plusieurs comptes
        ══════════════════════════════════════════ --}}
        @elseif($step === 'select')

        @php $candidates = session('reset_candidates', []); @endphp

        <div class="rp-icon navy">
            <svg width="26" height="26" fill="none" viewBox="0 0 24 24">
                <path stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                      d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
        </div>

        <h1 class="rp-title">Plusieurs comptes trouvés</h1>
        <p class="rp-subtitle">Cet email est associé à plusieurs comptes. Sélectionnez celui pour lequel vous souhaitez réinitialiser le mot de passe.</p>

        <div style="text-align:center">
            <div class="account-badge">
                <svg width="12" height="12" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-width="2" stroke-linecap="round"
                          d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                {{ count($candidates) }} compte{{ count($candidates) > 1 ? 's' : '' }} associé{{ count($candidates) > 1 ? 's' : '' }} à cet email
            </div>
        </div>

        @if($errors->has('select_error'))
            <div class="alert alert-error">
                <svg width="15" height="15" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-width="2" stroke-linecap="round"
                          d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                {{ $errors->first('select_error') }}
            </div>
        @endif

        <form action="{{ route('reset.selectAccount') }}" method="POST" id="selectForm">
            @csrf

            <div style="margin-bottom:8px">
                @foreach($candidates as $c)
                @php
                    $initials = strtoupper(substr($c['prenoms'], 0, 1) . substr($c['nom'], 0, 1));
                @endphp
                <label class="account-card" id="card_{{ $c['id'] }}"
                       onclick="selectCard({{ $c['id'] }})">
                    <input type="radio" name="auditeur_id"
                           value="{{ $c['id'] }}" id="radio_{{ $c['id'] }}">
                    <div class="account-avatar" id="avatar_{{ $c['id'] }}">{{ $initials }}</div>
                    <div style="flex:1; min-width:0">
                        <div class="account-name">{{ $c['prenoms'] }} {{ strtoupper($c['nom']) }}</div>
                        <div class="account-mat">{{ $c['Matricule'] }}</div>
                    </div>
                    <div class="account-check" id="check_{{ $c['id'] }}">
                        <svg width="10" height="10" fill="none" viewBox="0 0 24 24"
                             style="display:none" id="checkIcon_{{ $c['id'] }}">
                            <path stroke="#fff" stroke-width="3" stroke-linecap="round"
                                  stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                </label>
                @endforeach
            </div>

            <button type="submit" class="btn-main" id="selectBtn" disabled>
                Continuer avec ce compte
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                          stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                </svg>
            </button>
        </form>

        <a href="{{ route('reset') }}" class="back-link">← Utiliser un matricule à la place</a>


        {{-- ══════════════════════════════════════════
             ÉTAPE 2 — Code OTP
        ══════════════════════════════════════════ --}}
        @elseif($step === 2)

        <div class="rp-icon">
            <svg width="26" height="26" fill="none" viewBox="0 0 24 24">
                <path stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                      d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
        </div>

        <h1 class="rp-title">Code de vérification</h1>
        <p class="rp-subtitle">Un code à 6 caractères a été envoyé à votre adresse email. Saisissez-le ci-dessous.</p>

        @if($errors->has('otp'))
            <div class="alert alert-error">
                <svg width="15" height="15" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-width="2" stroke-linecap="round"
                          d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                {{ $errors->first('otp') }}
            </div>
        @endif

        @if(session('otp_sent'))
            <div class="alert alert-success">
                <svg width="15" height="15" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-width="2" stroke-linecap="round"
                          stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Code envoyé avec succès !
            </div>
        @endif

        {{-- Barre de décompte --}}
        <div class="countdown-wrap">
            <div class="countdown-bar" id="progressBar" style="width:100%"></div>
        </div>
        <p class="countdown-text" id="countdownText">
            Code valide encore <strong id="timerDisplay">5:00</strong>
        </p>

        <form action="{{ route('reset.verifyOtp') }}" method="POST"
              id="otpForm" style="margin-top:22px">
            @csrf
            <label class="rp-label"
                   style="text-align:center; display:block; margin-bottom:10px">
                Votre code OTP
            </label>

            <div class="otp-wrapper">
                @for($i = 0; $i < 6; $i++)
                <input type="text"
                       class="otp-single"
                       maxlength="1"
                       data-index="{{ $i }}"
                       autocomplete="off"
                       inputmode="text"
                       id="otp_{{ $i }}">
                @endfor
            </div>
            <input type="hidden" name="otp" id="otpHidden">

            <button type="submit" class="btn-main" id="verifyBtn" style="margin-top:16px">
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-width="2" stroke-linecap="round"
                          stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Valider le code
            </button>
        </form>

        {{-- Section renvoyer — visible uniquement à expiration --}}
        <div id="resendSection"
             style="display:none; margin-top:16px; text-align:center; padding:14px;
                    background:var(--gray-50); border-radius:var(--radius-md);
                    border:1px solid var(--gray-100)">
            <p style="color:var(--gray-500); font-size:0.8rem; margin-bottom:10px">
                Le code a expiré et a été invalidé pour votre sécurité.
            </p>
            <button type="button"
                    onclick="window.location='{{ route('reset') }}'"
                    class="btn-ghost">
                🔄 Demander un nouveau code
            </button>
        </div>

        <a href="{{ route('index') }}" class="back-link">← Retour à la connexion</a>


        {{-- ══════════════════════════════════════════
             ÉTAPE 3 — Nouveau mot de passe
        ══════════════════════════════════════════ --}}
        @elseif($step === 3)

        <div class="rp-icon green">
            <svg width="26" height="26" fill="none" viewBox="0 0 24 24">
                <path stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                      d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
            </svg>
        </div>

        <h1 class="rp-title">Nouveau mot de passe</h1>
        <p class="rp-subtitle">Choisissez un mot de passe sécurisé d'au moins 6 caractères.</p>

        @if($errors->any())
            <div class="alert alert-error">
                <svg width="15" height="15" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-width="2" stroke-linecap="round"
                          d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('reset.changePassword') }}" method="POST">
            @csrf

            <div style="margin-bottom:18px">
                <label class="rp-label">Nouveau mot de passe</label>
                <div class="pw-wrap">
                    <input type="password"
                           name="mot_de_passe"
                           id="pw1"
                           class="rp-input no-icon"
                           style="padding-right:42px"
                           placeholder="••••••••"
                           required
                           minlength="6">
                    <button type="button" class="pw-toggle" onclick="togglePw('pw1')">
                        <svg width="17" height="17" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                  d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="2"/>
                        </svg>
                    </button>
                </div>
                <div class="strength-bar-wrap">
                    <div class="strength-bar" id="strengthBar"></div>
                </div>
                <p class="strength-text" id="strengthText"></p>
            </div>

            <div>
                <label class="rp-label">Confirmer le mot de passe</label>
                <div class="pw-wrap">
                    <input type="password"
                           name="mot_de_passe_confirmation"
                           id="pw2"
                           class="rp-input no-icon"
                           style="padding-right:42px"
                           placeholder="••••••••"
                           required
                           minlength="6">
                    <button type="button" class="pw-toggle" onclick="togglePw('pw2')">
                        <svg width="17" height="17" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                  d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="2"/>
                        </svg>
                    </button>
                </div>
                <p id="matchText" style="font-size:0.74rem; margin-top:5px; min-height:16px"></p>
            </div>

            <button type="submit" class="btn-main green-btn" style="margin-top:20px">
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-width="2" stroke-linecap="round"
                          stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
                Réinitialiser le mot de passe
            </button>
        </form>

        @endif

    </div>{{-- /rp-card --}}
</div>{{-- /rp-body --}}

<script>
// ══════════════════════════════════════
// OTP — Navigation entre cases
// ══════════════════════════════════════
(function () {
    const inputs = document.querySelectorAll('.otp-single');
    if (!inputs.length) return;

    inputs.forEach((input, idx) => {
        input.addEventListener('input', e => {
            const val = e.target.value.replace(/[^a-zA-Z0-9]/g, '').toUpperCase();
            e.target.value = val.slice(-1);
            e.target.classList.toggle('filled', val.length > 0);
            if (val && idx < inputs.length - 1) inputs[idx + 1].focus();
            updateHidden();
        });

        input.addEventListener('keydown', e => {
            if (e.key === 'Backspace' && !input.value && idx > 0) {
                inputs[idx - 1].focus();
                inputs[idx - 1].value = '';
                inputs[idx - 1].classList.remove('filled');
                updateHidden();
            }
        });

        input.addEventListener('paste', e => {
            e.preventDefault();
            const pasted = (e.clipboardData.getData('text') || '')
                .replace(/[^a-zA-Z0-9]/g, '').toUpperCase();
            [...pasted].slice(0, 6).forEach((ch, i) => {
                if (inputs[i]) { inputs[i].value = ch; inputs[i].classList.add('filled'); }
            });
            inputs[Math.min(pasted.length, 5)]?.focus();
            updateHidden();
        });
    });

    function updateHidden() {
        const h = document.getElementById('otpHidden');
        if (h) h.value = [...inputs].map(i => i.value).join('');
    }

    inputs[0]?.focus();
})();

// ══════════════════════════════════════
// COUNTDOWN — Décompte 5 minutes
// (à 0 : efface visuellement + montre bouton renvoyer)
// La suppression réelle en BDD se fait côté serveur dans verifyOtp()
// ══════════════════════════════════════
(function () {
    const bar     = document.getElementById('progressBar');
    const timer   = document.getElementById('timerDisplay');
    const text    = document.getElementById('countdownText');
    const resend  = document.getElementById('resendSection');
    const btn     = document.getElementById('verifyBtn');
    if (!bar) return;

    const total         = 300;
    const serverExpires = {{ $expiresAt }};
    let remaining = Math.max(0, serverExpires - Math.floor(Date.now() / 1000));

    function tick() {
        if (remaining <= 0) {
            bar.style.width = '0%';
            bar.className   = 'countdown-bar danger';
            text.className  = 'countdown-text expired';
            text.innerHTML  = '<strong>Code expiré</strong> — Il a été invalidé. Demandez-en un nouveau.';
            if (resend) resend.style.display = 'block';
            if (btn)    btn.disabled = true;
            return;
        }

        const pct = (remaining / total) * 100;
        bar.style.width = pct + '%';
        bar.className   = 'countdown-bar' + (pct < 20 ? ' danger' : pct < 40 ? ' warning' : '');

        const m = Math.floor(remaining / 60);
        const s = remaining % 60;
        timer.textContent = m + ':' + String(s).padStart(2, '0');

        remaining--;
        setTimeout(tick, 1000);
    }
    tick();
})();

// ══════════════════════════════════════
// PASSWORD — Afficher / masquer
// ══════════════════════════════════════
function togglePw(id) {
    const el = document.getElementById(id);
    if (el) el.type = el.type === 'password' ? 'text' : 'password';
}

// ══════════════════════════════════════
// PASSWORD — Force + correspondance
// ══════════════════════════════════════
(function () {
    const pw1 = document.getElementById('pw1');
    const pw2 = document.getElementById('pw2');
    if (!pw1) return;

    pw1.addEventListener('input', () => {
        const val = pw1.value;
        let score = 0;
        if (val.length >= 6)              score++;
        if (val.length >= 10)             score++;
        if (/[A-Z]/.test(val) && /[a-z]/.test(val)) score++;
        if (/[0-9]/.test(val))            score++;
        if (/[^A-Za-z0-9]/.test(val))     score++;

        const bar  = document.getElementById('strengthBar');
        const text = document.getElementById('strengthText');
        bar.style.width = ((score / 5) * 100) + '%';

        const levels = [
            { max: 1, color: '#ef4444', label: 'Très faible' },
            { max: 2, color: '#f59e0b', label: 'Faible'      },
            { max: 3, color: '#eab308', label: 'Moyen'        },
            { max: 4, color: '#22c55e', label: 'Fort'         },
            { max: 5, color: '#059669', label: 'Très fort ✓'  },
        ];
        const lvl = levels.find(l => score <= l.max) || levels[4];
        bar.style.background = lvl.color;
        text.textContent     = val.length ? lvl.label : '';
        text.style.color     = lvl.color;

        checkMatch();
    });

    if (pw2) pw2.addEventListener('input', checkMatch);

    function checkMatch() {
        const mt = document.getElementById('matchText');
        if (!mt || !pw2 || !pw2.value) return;
        if (pw1.value === pw2.value) {
            mt.textContent = '✓ Les mots de passe correspondent';
            mt.style.color = '#059669';
        } else {
            mt.textContent = '✗ Les mots de passe ne correspondent pas';
            mt.style.color = '#ef4444';
        }
    }
})();

// ══════════════════════════════════════
// ACCOUNT SELECTION — Choix du compte
// ══════════════════════════════════════
function selectCard(id) {
    document.querySelectorAll('.account-card').forEach(c => c.classList.remove('selected'));
    document.querySelectorAll('[id^="checkIcon_"]').forEach(i => i.style.display = 'none');

    const card  = document.getElementById('card_'      + id);
    const radio = document.getElementById('radio_'     + id);
    const icon  = document.getElementById('checkIcon_' + id);
    const btn   = document.getElementById('selectBtn');

    if (card)  card.classList.add('selected');
    if (radio) radio.checked = true;
    if (icon)  icon.style.display = 'block';
    if (btn)   btn.disabled = false;
}
</script>

@endsection
