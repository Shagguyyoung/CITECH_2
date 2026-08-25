<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Notification d'Abandon et Report</title>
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
            max-width: 650px;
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
            font-size: 22px;
            margin: 0;
            text-transform: uppercase;
        }

        .section {
            margin-bottom: 20px;
        }

        .label {
            font-weight: bold;
        }

        .dynamic {
            color: red;
            font-weight: bold;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        .info-table td {
            padding: 8px 5px;
            border-bottom: 1px solid #000;
        }

        .password-box {
            border: 2px solid #000;
            padding: 15px;
            text-align: center;
            margin: 25px 0;
        }

        .password-box .dynamic {
            font-size: 20px;
            letter-spacing: 2px;
        }

        .footer {
            border-top: 2px solid #000;
            padding-top: 15px;
            text-align: center;
            font-size: 13px;
        }
    </style>
</head>
<body>

<div class="container">

    <!-- EN-TÊTE -->
    <div class="header">
        <h1>Notification d'Abandon et Report</h1>
    </div>

    <!-- CONTENU -->
    <div class="section">
        <p>
            Bonjour 
            <span class="dynamic">{{ $data['nom'] }} {{ $data['prenoms'] }}</span>,
        </p>

        <p>
            Nous vous informons que suite à votre abandon de la session précédente,
            votre dossier a été <strong>reporté vers la nouvelle session académique</strong>.
        </p>
    </div>

    <!-- INFORMATIONS -->
    <div class="section">
        <table class="info-table">
            <tr>
                <td class="label">Ancien matricule</td>
                <td class="dynamic">{{ $data['ancien_matricule'] }}</td>
            </tr>
            <tr>
                <td class="label">Nouveau matricule</td>
                <td class="dynamic">{{ $data['nouveau_matricule'] }}</td>
            </tr>
            <tr>
                <td class="label">Classe</td>
                <td class="dynamic">{{ $data['classe'] }}</td>
            </tr>
        </table>
    </div>

    <!-- MOT DE PASSE -->
    <div class="password-box">
        <p class="label">Votre nouveau mot de passe</p>
        <p class="dynamic">{{ $data['mot_de_passe'] }}</p>
    </div>

    <p>
        Veuillez utiliser votre <strong>nouveau matricule</strong> pour vous connecter
        à la plateforme et poursuivre vos démarches académiques.
    </p>

    <!-- PIED DE PAGE -->
    <div class="footer">
        <p>
            <strong>{{ $data['ecole'] }}</strong><br>
            Service des Admissions
        </p>
        <p>Ce message est automatique, merci de ne pas y répondre.</p>
    </div>

</div>

</body>
</html>
