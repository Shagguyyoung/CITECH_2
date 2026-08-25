<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notification</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            font-family: 'Segoe UI', Tahoma, Arial, sans-serif;
            line-height: 1.7;
        }

        .email-wrapper {
            padding: 30px 15px;
        }

        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.25);
        }

        /* Header */
        .email-header {
            background: linear-gradient(135deg, #b31c79 0%, #9c1863 100%);
            padding: 30px 25px;
            text-align: center;
            color: #ffffff;
        }

        .email-header h1 {
            margin: 0;
            font-size: 26px;
            font-weight: 700;
        }

        .email-header p {
            margin-top: 8px;
            font-size: 15px;
            opacity: 0.9;
        }

        /* Content */
        .email-content {
            padding: 35px 30px;
            font-size: 16px;
            color: #444;
            background: #ffffff;
        }

        .email-content p {
            margin-bottom: 16px;
        }

        .email-content strong {
            color: #b31c79;
        }

        /* Footer */
        .email-footer {
            background: #f8f9fa;
            padding: 25px;
            text-align: center;
            font-size: 13px;
            color: #777;
            border-top: 3px solid #b31c79;
        }

        .email-footer a {
            color: #b31c79;
            text-decoration: none;
            font-weight: 600;
        }

        @media screen and (max-width: 600px) {
            .email-content {
                padding: 25px 20px;
            }

            .email-header h1 {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>
    <div class="email-wrapper">
        <div class="email-container">

            <!-- Header -->
            <div class="email-header">
                <h1>📩 Notification</h1>
                <p>Veuillez lire attentivement le message ci-dessous</p>
            </div>

            <!-- Content -->
            <div class="email-content">
                {!! $messageContent !!}
            </div>

            <!-- Footer -->
            <div class="email-footer">
                <p>
                    Cet email a été envoyé automatiquement.<br>
                    Merci de ne pas y répondre.
                </p>

                <p style="margin-top: 10px;">
                    © {{ date('Y') }} — Tous droits réservés
                </p>
            </div>

        </div>
    </div>
</body>
</html>
