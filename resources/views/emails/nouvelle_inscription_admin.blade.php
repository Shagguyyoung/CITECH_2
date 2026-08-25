<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Nouvelle Inscription</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    
    <div style="background-color: #f9f9f9; padding: 30px; border: 1px solid #ddd;">
        
        <p style="font-size: 16px; margin-bottom: 20px;">
            Il y a un nouvel inscrit pour le {{ $classe->nom }} {{ $filiere->nom }}
        </p>
        
        <div style="margin-bottom: 20px;">
            <p style="margin: 5px 0; font-size: 16px;">
                <strong>Nom:</strong> {{ strtoupper($auditeur->nom) }} {{ strtoupper($auditeur->prenoms) }}
            </p>
            <p style="margin: 5px 0; font-size: 16px;">
                <strong>Code:</strong> {{ $matricule }}
            </p>
        </div>
        
        <div style="margin-top: 30px;">
            <p style="margin: 5px 0; font-size: 16px;">
                Cordialement,
            </p>
            <p style="margin: 5px 0; font-size: 16px;">
                <strong>L'équipe du recrutement et des admissions</strong>
            </p>
            <p style="margin: 5px 0; font-size: 16px;">
                ISAE-ISM Paris Executive Education
            </p>
            <p style="margin: 5px 0; font-size: 16px;">
                <a href="#" style="color: #f24c21; text-decoration: none;">admissions@caf-blearn.net</a>
            </p>
        </div>
        
    </div>
    
    <div style="margin-top: 20px; padding-top: 15px; border-top: 1px solid #333; text-align: center; font-size: 12px; color: #666;">
        <p style="margin: 0;">
            ____________________
        </p>
        <p style="margin: 10px 0;">
            Ce message a été généré automatiquement
        </p>
        <p style="margin: 0;">
            .<br>
            Merci de ne pas y répondre.
        </p>
    </div>
    
</body>
</html>