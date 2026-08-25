<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admission favorable</title>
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
            max-width: 700px;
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

        .info-box {
            border: 1px solid #000;
            padding: 15px;
            margin: 20px 0;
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
            text-transform: uppercase;
            font-size: 15px;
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
            padding: 15px;
            text-align: center;
            font-weight: bold;
            margin: 25px 0;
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
        <h1>Admission favorable</h1>
    </div>

    <div class="important">
        MERCI D’ACCUSER RÉCEPTION DE CET E-MAIL EN INDIQUANT VOTRE IDENTIFIANT
    </div>

    <!-- CONTENU -->
    <div class="section">
        <p>
            Monsieur <strong class="dynamic">{{ $auditeur->nom }} {{ $auditeur->prenoms }}</strong>,
        </p>

        <p>
            Nous avons le plaisir de vous informer que le jury a retenu votre candidature
            au programme <span class="dynamic">{{ $auditeur->programme ?? 'EME' }}</span>.
        </p>
    </div>

    <!-- INFORMATIONS -->
    <div class="info-box">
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
        Cet identifiant devra être utilisé dans tous vos échanges et documents
        pendant toute la durée de votre formation.
    </p>

    <p>
        <strong>
            Votre admission deviendra définitive après validation du règlement
            des frais de scolarité.
        </strong>
    </p>

    <!-- ACCÈS -->
    <div class="credentials">
        <h3>Accès à votre espace auditeur</h3>

        <p>
            Adresse : <span class="dynamic">{{ config('app.url') }}/espace-auditeur</span>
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

    <!-- ESPACE AUDITEUR -->
    <div class="section">
        <p><strong>Votre espace auditeur vous permet :</strong></p>
        <ul class="list">
            <li>De vérifier et mettre à jour vos informations personnelles</li>
            <li>De finaliser vos engagements financiers et consulter vos reçus</li>
            <li>D’accéder aux informations de votre centre et de l’équipe pédagogique</li>
            <li>De suivre l’état et la complétude de votre dossier</li>
            <li>De communiquer avec l’administration</li>
        </ul>
    </div>

    <!-- AVERTISSEMENT -->
    <div class="warning">
        En cas de non-respect des procédures, vous vous exposez à une suspension de la formation
    </div>

    <p>
        Vous recevrez prochainement un e-mail de la Direction du Programme
        contenant vos accès à la plateforme pédagogique.
    </p>

    <p>
        Restant à votre disposition pour toute information complémentaire.
    </p>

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
