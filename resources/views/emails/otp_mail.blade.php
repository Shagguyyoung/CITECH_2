<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 0; }
        .container { max-width: 480px; margin: 40px auto; background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
        .header { background: linear-gradient(135deg, #1e3a5f, #2d6a9f); padding: 32px; text-align: center; }
        .header h1 { color: #fff; margin: 0; font-size: 22px; }
        .body { padding: 32px; text-align: center; }
        .otp-box { display: inline-block; background: #f0f7ff; border: 2px dashed #2d6a9f; border-radius: 12px; padding: 20px 40px; margin: 24px 0; }
        .otp-code { font-size: 40px; font-weight: bold; letter-spacing: 10px; color: #1e3a5f; font-family: monospace; }
        .warning { color: #e53e3e; font-size: 13px; margin-top: 8px; }
        .footer { background: #f9f9f9; padding: 16px; text-align: center; font-size: 12px; color: #999; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Réinitialisation du mot de passe</h1>
        </div>
        <div class="body">
            <p>Bonjour <strong>{{ $auditeur->prenoms }} {{ $auditeur->nom }}</strong>,</p>
            <p>Voici votre code de vérification :</p>
            <div class="otp-box">
                <div class="otp-code">{{ $otp }}</div>
            </div>
            <p class="warning">⚠️ Ce code expire dans <strong>5 minutes</strong>.</p>
            <p>Si vous n'avez pas demandé cette réinitialisation, ignorez cet email.</p>
        </div>
        <div class="footer">{{ config('app.name') }} &mdash; Ne pas répondre à cet email.</div>
    </div>
</body>
</html>
