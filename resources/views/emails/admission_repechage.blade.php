<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admission conditionnelle</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #ffffff;
            color: #000000;
            margin: 0;
            padding: 30px;
            line-height: 1.6;
        }

        .container {
            max-width: 720px;
            margin: 0 auto;
            border: 1px solid #000;
            padding: 30px;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }

        .header h1 {
            margin: 0;
            font-size: 22px;
            text-transform: uppercase;
        }

        .important {
            text-align: center;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 25px;
        }

        .dynamic {
            color: red;
            font-weight: bold;
        }

        .section {
            margin-bottom: 20px;
        }

        .box {
            border: 1px solid #000;
            padding: 20px;
            margin: 25px 0;
        }

        .box h3 {
            margin-top: 0;
            font-size: 15px;
            text-transform: uppercase;
        }

        .info-row {
            margin: 8px 0;
        }

        .credentials {
            border: 2px solid #000;
            padding: 20px;
            margin: 25px 0;
        }

        .credentials h3 {
            margin-top: 0;
            font-size: 15px;
            text-transform: uppercase;
        }

        .list {
            margin-top: 10px;
            padding-left: 20px;
        }

        .list li {
            margin-bottom: 8px;
        }

        .warning {
            border: 2px solid #000;
            padding: 20px;
            margin: 25px 0;
            font-weight: bold;
        }

        .footer {
            border-top: 2px solid #000;
            padding-top: 15px;
            margin-top: 30px;
            text-align: center;
            font-size: 13px;
        }
    </style>
</head>
<body>

<div class="container">

    <!-- EN-TÊTE -->
    <div class="header">
        <h1>Admission conditionnelle</h1>
    </div>

    <div class="important">
        MERCI D’ACCUSER RÉCEPTION DE CET E-MAIL EN INDIQUANT VOTRE IDENTIFIANT
    </div>

    <!-- INTRODUCTION -->
    <div class="section">
        <p>
            Monsieur <strong class="dynamic">{{ $auditeur->nom }} {{ $auditeur->prenoms }}</strong>,
        </p>

        <p>
            Vous avez candidaté au programme
            <span class="dynamic">{{ $auditeur->programme ?? 'EME' }}</span>.
        </p>
    </div>

    <!-- ANALYSE -->
    <div class="box">
        <h3>Analyse de votre candidature</h3>

        <p>
            Après étude de votre dossier et des résultats de vos tests, le jury a estimé que
            vos prérequis pourraient être insuffisants pour suivre et réussir la formation
            dans des conditions optimales.
        </p>

        <p>
            Toutefois, compte tenu de votre motivation, nous vous proposons une
            <strong>admission conditionnelle</strong> à la promotion
            <span class="dynamic">{{ $auditeur->programme ?? 'EME' }}</span>,
            sous réserve d’un engagement personnel renforcé dès le début de la formation.
        </p>
    </div>

    <!-- ENGAGEMENT -->
    <div class="warning">
        Si vous décidez de maintenir votre candidature en toute connaissance de cause,
        vous devrez confirmer par retour de ce mail votre engagement à fournir les efforts nécessaires.
    </div>

    <p>
        Nous espérons que vous saurez saisir cette opportunité pour démontrer votre capacité
        à surmonter les exigences de la formation.
    </p>

    <!-- INFORMATIONS -->
    <div class="box">
        <div class="info-row">
            <strong>Centre de séminaire :</strong>
            <span class="dynamic">{{ $auditeur->centre_seminaire ?? 'Paris' }}</span>
        </div>

        <div class="info-row">
            <strong>Identifiant (matricule) :</strong>
            <span class="dynamic">{{ $auditeur->Matricule }}</span>
        </div>
    </div>

    <p>
        Cet identifiant devra être utilisé dans toutes vos correspondances
        pendant votre formation.
    </p>

    <p>
        <strong>
            Votre admission ne sera définitive qu’après validation du règlement
            des frais de scolarité.
        </strong>
    </p>

    <!-- ACCÈS -->
    <div class="credentials">
        <h3>Accès à votre espace auditeur</h3>

        <p>
            Adresse :
            <span class="dynamic">{{ config('app.url') }}/espace-auditeur</span>
        </p>

        <p>
            <strong>Identifiant :</strong>
            <span class="dynamic">{{ $auditeur->Matricule }}</span>
        </p>

        <p>
            <strong>Mot de passe :</strong>
            Votre mot de passe habituel
        </p>
    </div>

    <!-- ESPACE -->
    <div class="section">
        <p><strong>Votre espace auditeur vous permet :</strong></p>
        <ul class="list">
            <li>De vérifier et mettre à jour vos informations personnelles</li>
            <li>De suivre vos engagements financiers et règlements</li>
            <li>D’accéder aux informations pédagogiques et administratives</li>
            <li>De suivre l’état d’avancement de votre dossier</li>
            <li>De communiquer avec les services administratifs</li>
        </ul>
    </div>

    <p>
        Vous recevrez prochainement un message de la Direction du Programme
        contenant vos accès à la plateforme pédagogique.
    </p>

    <p>Restant à votre disposition pour toute information complémentaire.</p>

    <p><strong>Bien cordialement,</strong></p>

    <!-- PIED DE PAGE -->
    <div class="footer">
        <p>
            <strong class="dynamic">{{ strtoupper($auditeur->programme ?? 'EME FINANCE') }}</strong><br>
            {{ strtoupper($auditeur->ecole_nom ?? 'ISM PARIS EXECUTIVE EDUCATION') }}
        </p>

        <p>
            ismparis@blearn.ac<br>
            admissions@caf-blearn.net
        </p>
    </div>

</div>

</body>
</html>
