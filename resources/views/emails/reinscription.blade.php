<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Confirmation de réinscription</title>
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

        .row {
            margin: 10px 0;
        }

        .footer {
            border-top: 2px solid #000;
            padding-top: 15px;
            margin-top: 30px;
            font-size: 13px;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="container">

    <!-- EN-TÊTE -->
    <div class="header">
        <h1>Confirmation de réinscription</h1>
    </div>

    <!-- SALUTATION -->
    <div class="section">
        <p>
            Bonjour <strong class="dynamic">{{ $data['nom'] }} {{ $data['prenoms'] }}</strong>,
        </p>
    </div>

    <!-- MESSAGE -->
    <div class="section">
        <p>
            Nous avons le plaisir de vous informer que votre réinscription pour
            l’année académique en cours a été effectuée avec succès.
        </p>

        <p>
            Vous êtes désormais inscrit(e) en classe
            <strong class="dynamic">{{ $data['classe'] }}</strong>
            au sein de l’établissement
            <strong class="dynamic">{{ $data['ecole'] }}</strong>.
        </p>
    </div>

    <!-- INFORMATIONS -->
    <div class="box">
        <p><strong>Vos informations académiques :</strong></p>

        <div class="row">
            <strong>Ancien matricule :</strong>
            <span class="dynamic">{{ $data['ancien_matricule'] }}</span>
        </div>

        <div class="row">
            <strong>Nouveau matricule :</strong>
            <span class="dynamic">{{ $data['nouveau_matricule'] }}</span>
        </div>

        <div class="row">
            <strong>Classe :</strong>
            <span class="dynamic">{{ $data['classe'] }}</span>
        </div>

        <div class="row">
            <strong>Email :</strong>
            <span class="dynamic">{{ $data['email'] }}</span>
        </div>
    </div>

    <!-- MOT DE PASSE -->
    <div class="box">
        <p><strong>Accès à votre espace :</strong></p>

        <div class="row">
            <strong>Mot de passe :</strong>
            <span class="dynamic">{{ $data['mot_de_passe'] }}</span>
        </div>

        <p style="font-size: 13px;">
            (Veuillez conserver ces informations et changer votre mot de passe
            lors de votre première connexion.)
        </p>
    </div>

    <!-- RAPPEL -->
    <div class="section">
        <p>
            Pour votre sécurité :
        </p>
        <ul>
            <li>Utilisez uniquement votre nouveau matricule</li>
            <li>Ne partagez jamais vos identifiants</li>
            <li>Modifiez votre mot de passe dès la première connexion</li>
        </ul>
    </div>

    <!-- SIGNATURE -->
    <div class="section">
        <p>
            Pour toute information complémentaire, nous restons à votre disposition.
        </p>

        <p>
            <strong>Bien cordialement,</strong><br>
            <strong class="dynamic">{{ $data['ecole'] }}</strong><br>
            Année académique
            <span class="dynamic">{{ date('Y') }}/{{ date('Y') + 1 }}</span>
        </p>
    </div>

    <!-- FOOTER -->
    <div class="footer">
        <p>
            Cet email a été généré automatiquement.<br>
            Merci de ne pas y répondre.
        </p>
        <p>
            © {{ date('Y') }} <span class="dynamic">{{ $data['ecole'] }}</span>
        </p>
    </div>

</div>

</body>
</html>
