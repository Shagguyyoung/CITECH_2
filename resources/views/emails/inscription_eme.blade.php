<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Confirmation d'inscription</title>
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

        .box p {
            margin: 8px 0;
        }

        .footer {
            border-top: 2px solid #000;
            padding-top: 15px;
            margin-top: 30px;
            font-size: 13px;
        }

        .center {
            text-align: center;
        }
    </style>
</head>
<body>

<div class="container">

    <!-- EN-TÊTE -->
    <div class="header">
        <h1>Confirmation d’inscription</h1>
    </div>

    <!-- SALUTATION -->
    <div class="section">
        <p>
            Bonjour <strong class="dynamic">{{ strtoupper($auditeur->nom) }}</strong>,
        </p>
    </div>

    <!-- MESSAGE -->
    <div class="section">
        <p>
            Nous vous remercions pour votre demande d’inscription au programme
            <strong class="dynamic">
                {{
                    $filiere->niveau === 'Master' ? 'EME' :
                    ($filiere->niveau === 'Doctorat' ? 'EDE' :
                    ($filiere->niveau === 'Bachelor' ? 'EBE' : $filiere->niveau))
                }}
                {{ $filiere->nom }}
            </strong>.
        </p>

        <p>
            Nous vous invitons à conserver précieusement vos accès à votre
            <strong>Espace Auditeur</strong>, accessible à l’adresse suivante :
        </p>

        <p>
            <span class="dynamic">https://ismparis.blearn.ac</span>
        </p>
    </div>

    <!-- ACCÈS -->
    <div class="box">
        <p><strong>Vos accès personnels :</strong></p>

        <p>
            <strong>Code d’identification :</strong>
            <span class="dynamic">{{ $matricule }}</span><br>
            (À indiquer dans toutes vos correspondances)
        </p>

        <p>
            <strong>Mot de passe :</strong>
            <span class="dynamic">{{ $plainPassword }}</span>
        </p>
    </div>

    <p>
        Ces informations vous permettront notamment d’accéder à votre dossier
        de pré-inscription et de suivre l’évolution de votre candidature.
    </p>

    <!-- SIGNATURE -->
    <div class="section">
        <p>Bien cordialement,</p>

        <p>
            <strong>
                L’équipe de
                <span class="dynamic">
                    {{
                        $filiere->niveau === 'Master' ? 'EME' :
                        ($filiere->niveau === 'Doctorat' ? 'EDE' :
                        ($filiere->niveau === 'Bachelor' ? 'EBE' : $filiere->niveau))
                    }}
                    {{ $filiere->nom }}
                </span>
            </strong>
        </p>

        <p>
            <span class="dynamic">ismparis@blearn.ac</span><br>
            <span class="dynamic">https://ismparis.blearn.ac</span>
        </p>
    </div>

    <!-- FOOTER -->
    <div class="footer center">
        <p>Ce message a été généré automatiquement.</p>
        <p>Merci de ne pas y répondre.</p>
    </div>

</div>

</body>
</html>
