<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
        "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Invitation – Test d'Admission</title>
</head>

<body style="margin:0; padding:0; background-color:#f4f4f4; font-family:Arial, Helvetica, sans-serif;">
<table width="100%" cellpadding="0" cellspacing="0" bgcolor="#f4f4f4">
    <tr>
        <td align="center" style="padding:30px 15px;">

            <!-- Container -->
            <table width="600" cellpadding="0" cellspacing="0" bgcolor="#ffffff"
                   style="border-collapse:collapse; border-radius:10px; overflow:hidden;">

                <!-- Header -->
                <tr>
                    <td bgcolor="#667eea" align="center" style="padding:40px 30px; color:#ffffff;">
                        <h1 style="margin:0; font-size:26px; font-weight:bold;">
                            🎓 Accédez à votre test d'admission
                        </h1>
                        <p style="margin-top:10px; font-size:15px; opacity:0.9;">
                            Étape importante de votre candidature
                        </p>
                    </td>
                </tr>

                <!-- Content -->
                <tr>
                    <td style="padding:35px 30px; color:#333333; font-size:16px; line-height:1.7;">

                        <p>Bonjour <strong>{{ $auditeur->nom }} {{ $auditeur->prenoms }}</strong>,</p>

                        @if($customMessage)
                            <p>{!! nl2br(e($customMessage)) !!}</p>
                        @else
                            <p>
                                Le jury de présélection de l’
                                <strong>Executive Master of Engineering (EME 1) – Logistique</strong>
                                a étudié votre dossier et vous autorise à passer le test d’admission.
                            </p>

                            <p>
                                Vous disposez de <strong>48 heures</strong> à compter de la réception de cet email
                                pour effectuer le test.
                            </p>

                            <p>
                                Connectez-vous à votre espace candidat :
                                <a href="https://ismparis.blearn.ac"
                                   style="color:#667eea; text-decoration:none; font-weight:bold;">
                                    https://ismparis.blearn.ac
                                </a>
                            </p>

                            <p>
                                ⏱️ Durée estimée du test : <strong>environ 1 heure</strong>
                            </p>
                        @endif

                        <!-- Box : Contenu -->
                        <table width="100%" cellpadding="18" cellspacing="0"
                               style="margin:25px 0; background-color:#667eea; border-radius:8px;">
                            <tr>
                                <td style="color:#ffffff; font-size:15px;">
                                    <strong style="font-size:17px;">📘 Contenu du test</strong><br/><br/>
                                    Test de <strong>40 minutes</strong> composé de <strong>4 parties</strong> :
                                    <ul style="margin:10px 0 0 18px; padding:0;">
                                        <li>Organisation personnelle</li>
                                        <li>Culture générale</li>
                                        <li>Notions en comptabilité et gestion</li>
                                        <li>Notions de base en logistique</li>
                                    </ul>
                                </td>
                            </tr>
                        </table>

                        <!-- Box : Infos test -->
                        <table width="100%" cellpadding="18" cellspacing="0"
                               style="margin:25px 0; background-color:#eef1ff; border-radius:8px;">
                            <tr>
                                <td style="color:#333; font-size:15px;">
                                    <strong style="font-size:16px;">📝 Informations du test</strong><br/><br/>
                                    <ul style="margin:0 0 0 18px; padding:0;">
                                        <li><strong>Titre :</strong> {{ $test->titre }}</li>
                                        @if($test->description)
                                            <li><strong>Description :</strong> {{ $test->description }}</li>
                                        @endif
                                        <li><strong>Durée :</strong> {{ $test->duree_minutes }} minutes</li>
                                        @if($dateLimite)
                                            <li>
                                                <strong>Date limite :</strong>
                                                {{ \Carbon\Carbon::parse($dateLimite)->format('d/m/Y à H:i') }}
                                            </li>
                                        @endif
                                    </ul>
                                </td>
                            </tr>
                        </table>

                        <!-- Assistance -->
                        <table width="100%" cellpadding="18" cellspacing="0"
                               style="margin:25px 0; background-color:#fff3cd; border-radius:8px;">
                            <tr>
                                <td style="color:#856404; font-size:14px;">
                                    <strong>🛠 Assistance technique</strong><br/><br/>
                                    Email :
                                    <a href="mailto:ismparis@blearn.ac"
                                       style="color:#856404; font-weight:bold;">
                                        ismparis@blearn.ac
                                    </a><br/>
                                    Téléphone : <strong>+225 59 97 53 72</strong>
                                </td>
                            </tr>
                        </table>

                        <!-- Button -->
                        <table width="100%" cellpadding="0" cellspacing="0" style="margin:35px 0;">
                            <tr>
                                <td align="center">
                                    <a href="{{ $testUrl }}" target="_blank"
                                       style="background-color:#667eea; color:#ffffff;
                                       text-decoration:none; padding:16px 40px;
                                       font-size:18px; font-weight:bold;
                                       border-radius:8px; display:inline-block;">
                                        🚀 Commencer le test
                                    </a>
                                </td>
                            </tr>
                        </table>

                        <p><strong>À vous de jouer !</strong></p>

                        <p style="margin-top:25px;">
                            L’équipe EME Logistique<br/>
                            <strong>ISM Paris Executive Education</strong><br/>
                            <a href="https://ismparis.blearn.ac"
                               style="color:#667eea; text-decoration:none;">
                                https://ismparis.blearn.ac
                            </a>
                        </p>

                    </td>
                </tr>

                <!-- Footer -->
                <tr>
                    <td bgcolor="#eeeeee" align="center" style="padding:20px; font-size:12px; color:#666;">
                        Ce message a été généré automatiquement.<br/>
                        Merci de ne pas y répondre.
                    </td>
                </tr>

            </table>
            <!-- /Container -->

        </td>
    </tr>
</table>
</body>
</html>
