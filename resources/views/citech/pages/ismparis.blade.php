@extends('citech.layouts.app')

@section('title', 'Formations Engineering - CITech')

@section('content')
    <!-- Header Section -->
    <header class="page-header">
        <div class="header-overlay"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 md:py-10 relative z-10">
            <div class="flex flex-col md:flex-row items-center justify-between gap-6">

                {{-- Logo gauche --}}
                <div class="logo-container">
                    <img src="{{ $logoLeft }}"
                         alt="{{ $ecole->nom ?? 'Logo' }}"
                         class="logo-image">
                </div>

                {{-- Contenu central --}}
                <div class="flex-1 text-center text-white px-4 min-w-0">
                    <h1 class="main-title">
                        @switch(strtolower($niveau))
                            @case('bachelor')
                                <span class="hidden lg:inline">Executive Bachelor of Engineering</span>
                                <span class="lg:hidden">Exec. Bachelor Engineering</span>
                            @break
                            @case('master')
                                <span class="hidden lg:inline">Executive Masterium of Engineering</span>
                                <span class="lg:hidden">Exec. Master Engineering</span>
                            @break
                            @case('doctorat')
                                <span class="hidden lg:inline">Executive Doctorat of Engineering</span>
                                <span class="lg:hidden">Exec. Doctorat Engineering</span>
                            @break
                        @endswitch
                    </h1>

                    <h2 class="subtitle">{{ $ecole->nom }}</h2>

                    {{-- Bande de promotion --}}
                    <div class="promotion-banner">
                        <div class="promotion-content">
                            @for ($i = 0; $i < 3; $i++)
                                <div class="promotion-item {{ $i > 0 ? 'ml-12' : '' }}">
                                    @if($promotion && ($classeEbe || $classeEde || $classeEme1))
                                        <span class="status-badge status-open">Ouverte</span>
                                        <span class="promotion-name">{{ $promotion->nom }}</span>
                                        <span class="separator">|</span>
                                        <span class="date-icon">📅</span>
                                        <span class="promotion-date">{{ \Carbon\Carbon::parse($promotion->annee_debut)->format('d/m/Y') }}</span>
                                        <span class="arrow">→</span>
                                        <span class="promotion-date">{{ \Carbon\Carbon::parse($promotion->annee_fin)->format('d/m/Y') }}</span>
                                    @elseif($promotion)
                                        <span class="status-badge status-closed">Fermée</span>
                                        <span class="promotion-name">{{ $promotion->nom }}</span>
                                        <span class="separator">|</span>
                                        <span class="date-icon">📅</span>
                                        <span class="promotion-date">{{ \Carbon\Carbon::parse($promotion->annee_debut)->format('d/m/Y') }}</span>
                                        <span class="arrow">→</span>
                                        <span class="promotion-date">{{ \Carbon\Carbon::parse($promotion->annee_fin)->format('d/m/Y') }}</span>
                                    @else
                                        <span class="status-badge">📢</span>
                                        <span class="promotion-name">Pas de promotion active</span>
                                        <span class="separator">|</span>
                                        <span class="next-intake">Prochaines rentrées à venir</span>
                                    @endif
                                </div>
                            @endfor
                        </div>
                    </div>
                </div>

                {{-- Logo droit --}}
                <div class="logo-container">
                    <img src="{{ $logoRight ?? asset('assets/upload/img/logo-1-remove.png') }}"
                         alt="{{ $ecole->nom ?? 'Logo' }}"
                         class="logo-image logo-right">
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container mx-auto px-4 py-12">

            <!-- Login & Video Section -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-16">

                <!-- Login Panel -->
                <div class="login-panel">
                    <div class="panel-inner">
                        <h3 class="panel-title">
                            <span class="icon">👤</span>
                            Espace Auditeurs
                        </h3>

                        <form class="login-form">
                            <div class="form-group">
                                <label for="identifiant" class="form-label">Identifiant</label>
                                <input type="text"
                                       id="identifiant"
                                       class="form-input"
                                       placeholder="Votre identifiant">
                            </div>

                            <div class="form-group">
                                <label for="password" class="form-label">Mot de passe</label>
                                <input type="password"
                                       id="password"
                                       class="form-input"
                                       placeholder="••••••••">
                            </div>

                            <button type="button" class="btn-login">
                                <span>Se connecter</span>
                                <svg class="btn-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </button>

                            <a href="#" class="forgot-link">
                                Mot de passe oublié ?
                            </a>
                        </form>
                    </div>
                </div>

                <!-- Video Section -->
                <div class="video-section lg:col-span-2">
                    <div class="video-container">
                        <iframe
                            src="https://www.youtube.com/embed/JUtx6sfELTo?rel=0&autoplay=1&loop=1&mute=1&playlist=JUtx6sfELTo&controls=1&modestbranding=1"
                            class="video-iframe"
                            frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen>
                        </iframe>
                    </div>

                    <!-- Social Links -->
                    <div class="social-section">
                        <a href="mailto:admissions@blearn.net" class="contact-btn">
                            <div class="contact-icon">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <span class="contact-text">Nous contacter</span>
                        </a>

                        <div class="social-links">
                            <a href="#" class="social-link facebook">
                                <svg viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                </svg>
                            </a>
                            <a href="#" class="social-link linkedin">
                                <svg viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Information Card -->
            <div class="info-card">
                <div class="info-card-inner">

                    <!-- About Section -->
                    <div class="about-section">
                        <div class="about-image">
                            <img src="{{ asset('assets/upload/img/image1.png') }}"
                                 alt="Professeur Alain RIVIERE"
                                 class="about-img">
                        </div>

                        <div class="about-content">
                            <div class="about-text">
                                <p class="text-paragraph">
                                    Fidèles à la vocation de l'ISAE-ISM Paris, nous proposons des formations qui allient l'excellence d'une grande école d'ingénieurs française et la diffusion de l'esprit et du savoir-faire « ingénieur » auprès du plus grand nombre.
                                </p>

                                <p class="text-paragraph">
                                    Ces {{ $label }} (Bac+5) délocalisés en Blended Learning autorisent l'accès à la formation sans quitter ni son pays ni son emploi. Ce format permet d'étudier à la fois de chez soi mais en contact permanent avec les enseignants et en face à face lors de regroupements réguliers.
                                </p>
                            </div>

                            <!-- Features Box -->
                            <div class="features-box">
                                <h4 class="features-title">
                                    <span class="features-icon">🎯</span>
                                    4 filières d'avenir avec 10 spécialités
                                </h4>
                                <div class="features-grid">
                                    <div class="feature-item">
                                        <span class="feature-dot"></span>
                                        <span class="feature-text">Data (Ingénierie Data, IA, TAL)</span>
                                    </div>
                                    <div class="feature-item">
                                        <span class="feature-dot"></span>
                                        <span class="feature-text">Finance (Finance d'entreprise, Ingénierie financière)</span>
                                    </div>
                                    <div class="feature-item">
                                        <span class="feature-dot"></span>
                                        <span class="feature-text">Logistique (Achats, Logistique industrielle, Supply Chain)</span>
                                    </div>
                                    <div class="feature-item">
                                        <span class="feature-dot"></span>
                                        <span class="feature-text">Complexité (Généraliste, Environnementale)</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Quote -->
                            <div class="quote-box">
                                <div class="quote-icon">"</div>
                                <p class="quote-text">
                                    L'esprit ingénieur est et restera sans aucun doute la solution dans un monde toujours plus complexe.
                                </p>
                                <p class="quote-author">
                                    — Professeur Alain RIVIERE, Recteur de CITech
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Programs Selection -->
                    <div class="programs-section">
                        <div class="programs-header">
                            <h2 class="programs-headline">
                                <span class="headline-badge">Devenez la solution</span>
                            </h2>
                            <h3 class="programs-subtitle">
                                Choisissez votre diplôme {{ $label }}
                            </h3>
                        </div>

                        <div class="programs-grid">
                            @forelse ($filieres as $filiere)
                                <a href="{{ route('accueil', ['filiere' => $filiere->abreviation, 'niveau' => $niveau]) }}"
                                   class="program-card">
                                    <div class="program-card-inner">
                                        <div class="program-icon">
                                            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                            </svg>
                                        </div>
                                        <h4 class="program-title">{{ $filiere->nom }}</h4>
                                        <p class="program-code">{{ $label }} {{ strtoupper($filiere->abreviation) }}</p>
                                        <div class="program-arrow">
                                            <span>Découvrir</span>
                                            <svg class="arrow-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                            </svg>
                                        </div>
                                    </div>
                                </a>
                            @empty
                                <div class="col-span-full">
                                    <div class="empty-state">
                                        <svg class="empty-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                        </svg>
                                        <p class="empty-text">Aucune filière disponible pour le moment</p>
                                    </div>
                                </div>
                            @endforelse
                        </div>

                        <!-- Doctorate CTA -->
                        <div class="doctorate-cta">
                            <div class="doctorate-badge">
                                <svg class="w-8 h-8 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 14l9-5-9-5-9 5 9 5z"/>
                                    <path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"/>
                                </svg>
                                <h2 class="doctorate-title">Choisissez la recherche appliquée</h2>
                                <p class="doctorate-subtitle">avec notre Executive Doctorat of Engineering</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="page-footer">
        <div class="container mx-auto px-4 py-8">
            <div class="footer-content">
                <img src="{{ asset('assets/upload/img/logo_abl_ok.png') }}"
                     alt="ABL Logo"
                     class="footer-logo">
            </div>
        </div>
    </footer>

<style>
/* Variables de couleurs */
:root {
    --orange-primary: #f24c21;
    --orange-dark: #d84315;
    --orange-light: rgba(242, 76, 33, 0.1);
    --white: #ffffff;
    --black: #1a1a1a;
    --gray-dark: #2d3748;
    --gray-light: #f7fafc;
}

/* Reset et base */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
}

/* Section principale */
.eme-section {
    background: linear-gradient(135deg, var(--black) 0%, var(--gray-dark) 50%, var(--black) 100%);
    min-height: 100vh;
}

/* Header */
.page-header {
    background: linear-gradient(135deg, var(--orange-primary) 0%, var(--orange-dark) 100%);
    position: relative;
    overflow: hidden;
    padding: 2rem 1rem;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
}

.header-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to bottom, transparent, rgba(0, 0, 0, 0.1));
    z-index: 1;
}

.page-header > .mx-auto {
    position: relative;
    z-index: 2;
}

/* Logos */
.logo-container {
    flex-shrink: 0;
    transition: transform 0.3s ease;
}

.logo-container:hover {
    transform: scale(1.05) rotate(2deg);
}

.logo-image {
    width: 80px;
    height: auto;
    object-fit: contain;
    filter: drop-shadow(0 4px 12px rgba(0, 0, 0, 0.3));
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border-radius: 12px;
    padding: 8px;
    border: 2px solid var(--white);
}

.logo-right {
    background: var(--white);
    border-radius: 50%;
}

@media (min-width: 640px) {
    .logo-image {
        width: 100px;
    }
}

@media (min-width: 1024px) {
    .logo-image {
        width: 140px;
    }
}

/* Titres header */
.main-title {
    font-size: 1.5rem;
    font-weight: 700;
    font-style: italic;
    color: var(--black);
    letter-spacing: 0.5px;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
    margin-bottom: 0.5rem;
}

.subtitle {
    font-size: 2rem;
    font-weight: 900;
    color: var(--white);
    text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.3);
    margin-bottom: 1.5rem;
}

@media (min-width: 768px) {
    .subtitle {
        font-size: 2.5rem;
    }
}

/* Promotion Banner */
.promotion-banner {
    margin-top: 1rem;
    overflow: hidden;
    position: relative;
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(10px);
    border-radius: 12px;
    padding: 1rem 0;
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.promotion-content {
    display: flex;
    animation: scroll 25s linear infinite;
    width: max-content;
}

@keyframes scroll {
    0% {
        transform: translateX(0);
    }
    100% {
        transform: translateX(-33.333%);
    }
}

.promotion-item {
    white-space: nowrap;
    color: var(--white);
    font-weight: 600;
    font-size: 0.875rem;
    display: inline-flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.5rem 1rem;
}

.status-badge {
    background: rgba(255, 255, 255, 0.25);
    padding: 0.25rem 0.75rem;
    border-radius: 6px;
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: var(--white);
}

.status-open {
    background: rgba(34, 197, 94, 0.3);
    color: #d1fae5;
}

.status-closed {
    background: rgba(239, 68, 68, 0.3);
    color: #fecaca;
}

.promotion-name {
    font-weight: 800;
    font-size: 1rem;
}

.separator {
    color: var(--orange-primary);
    opacity: 0.8;
}

.date-icon {
    color: var(--orange-primary);
}

.promotion-date {
    font-size: 0.875rem;
}

.arrow {
    color: var(--orange-primary);
    opacity: 0.8;
}

.next-intake {
    color: var(--orange-primary);
    font-weight: 600;
}

/* Main Content */
.main-content {
    padding: 3rem 1rem;
}

@media (min-width: 768px) {
    .main-content {
        padding: 4rem 0;
    }
}

/* Login Panel */
.login-panel {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(20px);
    border-radius: 20px;
    border: 2px solid rgba(255, 255, 255, 0.2);
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
    overflow: hidden;
    transition: transform 0.3s ease;
}

.login-panel:hover {
    transform: translateY(-4px);
    border-color: var(--orange-primary);
}

.panel-inner {
    padding: 2rem;
}

.panel-title {
    font-size: 1.75rem;
    font-weight: 800;
    color: var(--black);
    text-align: center;
    margin-bottom: 2rem;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.75rem;
}

.icon {
    font-size: 2rem;
}

.login-form {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.form-label {
    color: var(--white);
    font-weight: 600;
    font-size: 0.875rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.form-input {
    width: 100%;
    padding: 1rem 1.125rem;
    border-radius: 12px;
    border: 2px solid rgba(255, 255, 255, 0.2);
    background: rgba(255, 255, 255, 0.1);
    color: var(--white);
    font-size: 1rem;
    transition: all 0.3s ease;
}

.form-input::placeholder {
    color: rgba(255, 255, 255, 0.5);
}

.form-input:focus {
    outline: none;
    border-color: var(--orange-primary);
    background: rgba(255, 255, 255, 0.15);
    box-shadow: 0 0 0 4px rgba(242, 76, 33, 0.1);
}

.btn-login {
    background: linear-gradient(135deg, var(--orange-primary) 0%, var(--orange-dark) 100%);
    color: var(--white);
    padding: 1rem 2rem;
    border-radius: 12px;
    font-weight: 700;
    font-size: 1.125rem;
    border: none;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.75rem;
    transition: all 0.3s ease;
    box-shadow: 0 4px 16px rgba(242, 76, 33, 0.3);
}

.btn-login:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 24px rgba(242, 76, 33, 0.4);
}

.btn-icon {
    width: 20px;
    height: 20px;
}

.forgot-link {
    color: var(--orange-primary);
    text-align: center;
    font-size: 0.875rem;
    text-decoration: underline;
    transition: opacity 0.3s ease;
}

.forgot-link:hover {
    opacity: 0.7;
}

/* Video Section */
.video-section {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.video-container {
    position: relative;
    width: 100%;
    padding-bottom: 56.25%;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
    border: 3px solid var(--orange-primary);
}

.video-iframe {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    border: none;
}

/* Social Section */
.social-section {
    display: flex;
    flex-direction: column;
    gap: 1rem;
    align-items: center;
}

@media (min-width: 640px) {
    .social-section {
        flex-direction: row;
        justify-content: space-between;
    }
}

.contact-btn {
    display: flex;
    align-items: center;
    gap: 1rem;
    color: var(--white);
    transition: all 0.3s ease;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    padding: 0.75rem 1.5rem;
    border-radius: 12px;
    border: 2px solid var(--orange-primary);
    text-decoration: none;
}

.contact-btn:hover {
    background: rgba(242, 76, 33, 0.2);
    transform: translateY(-2px);
}

.contact-icon {
    background: rgba(242, 76, 33, 0.2);
    padding: 0.75rem;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.contact-text {
    font-weight: 700;
    font-size: 1.125rem;
}

.social-links {
    display: flex;
    gap: 1rem;
}

.social-link {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
    color: var(--white);
    text-decoration: none;
    font-weight: 700;
    font-size: 1.125rem;
    background: var(--orange-primary);
    box-shadow: 0 4px 16px rgba(242, 76, 33, 0.3);
}

.social-link:hover {
    transform: translateY(-4px) scale(1.1);
    box-shadow: 0 8px 32px rgba(242, 76, 33, 0.4);
    background: var(--orange-dark);
}

.social-link svg {
    width: 24px;
    height: 24px;
}

/* Info Card */
.info-card {
    background: var(--white);
    border-radius: 24px;
    box-shadow: 0 20px 80px rgba(0, 0, 0, 0.2);
    overflow: hidden;
    margin-top: 2rem;
}

.info-card-inner {
    padding: 3rem;
}

@media (max-width: 768px) {
    .info-card-inner {
        padding: 1.5rem;
    }
}

/* About Section */
.about-section {
    display: grid;
    grid-template-columns: 1fr;
    gap: 3rem;
    margin-bottom: 4rem;
}

@media (min-width: 1024px) {
    .about-section {
        grid-template-columns: 1fr 2fr;
        gap: 4rem;
    }
}

.about-image {
    display: flex;
    align-items: flex-start;
    justify-content: center;
}

.about-img {
    width: 100%;
    max-width: 300px;
    height: auto;
    border-radius: 16px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
    border: 3px solid var(--orange-primary);
}

.about-content {
    display: flex;
    flex-direction: column;
    gap: 2rem;
}

.about-text {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.text-paragraph {
    font-size: 1.125rem;
    line-height: 1.7;
    color: var(--black);
}

/* Features Box */
.features-box {
    background: linear-gradient(to right, rgba(242, 76, 33, 0.1), rgba(242, 76, 33, 0.05));
    border-left: 4px solid var(--orange-primary);
    padding: 1.5rem;
    border-radius: 12px;
}

.features-title {
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--orange-primary);
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.features-icon {
    font-size: 1.5rem;
}

.features-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 0.75rem;
}

@media (min-width: 768px) {
    .features-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

.feature-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.feature-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background-color: var(--orange-primary);
    flex-shrink: 0;
}

.feature-text {
    color: var(--black);
    font-size: 1rem;
}

/* Quote Box */
.quote-box {
    background: var(--white);
    color: var(--black);
    padding: 2rem;
    border-radius: 16px;
    border-left: 4px solid var(--orange-primary);
    position: relative;
}

.quote-icon {
    font-size: 4rem;
    color: var(--orange-primary);
    line-height: 1;
    margin-bottom: -1rem;doctorat
}

.quote-text {
    font-size: 1.25rem;
    font-style: italic;
    line-height: 1.6;
    margin-bottom: 1rem;
    color: var(--black);
}

.quote-author {
    font-size: 1rem;
    color: var(--black);
    font-weight: 600;
}

/* Programs Section */
.programs-section {
    margin-top: 4rem;
}

.programs-header {
    text-align: center;
    margin-bottom: 3rem;
}

.programs-headline {
    margin-bottom: 1rem;
}

.headline-badge {
    display: inline-block;
    background: var(--orange-primary);
    color: var(--white);
    padding: 0.75rem 2rem;
    border-radius: 50px;
    font-weight: 700;
    font-size: 1.125rem;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.programs-subtitle {
    font-size: 2rem;
    font-weight: 800;
    color: var(--black);
    margin-top: 1rem;
}

@media (min-width: 768px) {
    .programs-subtitle {
        font-size: 2.5rem;
    }
}

/* Programs Grid */
.programs-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 1.5rem;
    margin-bottom: 3rem;
}

@media (min-width: 640px) {
    .programs-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (min-width: 1024px) {
    .programs-grid {
        grid-template-columns: repeat(4, 1fr);
    }
}

.program-card {
    background: var(--white);
    border: 2px solid var(--orange-light);
    border-radius: 16px;
    padding: 1.5rem;
    text-decoration: none;
    transition: all 0.3s ease;
    display: block;
}

.program-card:hover {
    transform: translateY(-8px);
    border-color: var(--orange-primary);
    box-shadow: 0 12px 32px rgba(242, 76, 33, 0.2);
}

.program-card-inner {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 1rem;
}

.program-icon {
    color: var(--orange-primary);
    margin-bottom: 0.5rem;
}

.program-title {
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--black);
    text-align: center;
    margin: 0;
}

.program-code {
    font-size: 0.875rem;
    color: var(--orange-primary);
    font-weight: 600;
    text-align: center;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.program-arrow {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--orange-primary);
    font-weight: 600;
    font-size: 0.875rem;
    margin-top: 0.5rem;
}

.arrow-icon {
    width: 16px;
    height: 16px;
    transition: transform 0.3s ease;
}

.program-card:hover .arrow-icon {
    transform: translateX(4px);
}

/* Empty State */
.empty-state {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 3rem;
    background: var(--gray-light);
    border-radius: 16px;
    text-align: center;
}

.empty-icon {
    width: 48px;
    height: 48px;
    color: var(--orange-primary);
    margin-bottom: 1rem;
}

.empty-text {
    color: var(--gray-dark);
    font-size: 1.125rem;
}

/* Doctorate CTA */
.doctorate-cta {
    background: var(--white);
    border-radius: 20px;
    padding: 3rem 2rem;
    text-align: center;
    position: relative;
    overflow: hidden;
}

.doctorate-cta::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(to right, var(--orange-primary), var(--orange-dark));
}

.doctorate-badge {
    display: flex;
    flex-direction: column;
    align-items: center;
    color: var(--white);
}

.doctorate-badge svg {
    color: var(--orange-primary);
}

.doctorate-title {
    font-size: 1.75rem;
    font-weight: 800;
    margin: 1rem 0 0.5rem;
    color: var(--black);
}

.doctorate-subtitle {
    font-size: 1.125rem;
    color: var(--orange-primary);
    font-weight: 600;
}

/* Footer */
.page-footer {
    background: var(--black);
    padding: 2rem 0;
    margin-top: 4rem;
    border-top: 4px solid var(--orange-primary);
}

.footer-content {
    display: flex;
    justify-content: center;
    align-items: center;
}

.footer-logo {
    height: 60px;
    width: auto;
    filter: brightness(0) invert(1);
}

/* Responsive adjustments */
@media (max-width: 640px) {
    .promotion-item {
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .main-title {
        font-size: 1.25rem;
    }

    .subtitle {
        font-size: 1.5rem;
    }

    .programs-subtitle {
        font-size: 1.5rem;
    }
}
</style>
@endsection
