<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Fiche de Candidat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 14px; }
        .section-title { background-color: #f8f9fa; padding: 8px; font-weight: bold; margin-top: 20px; }
        .content-box { border: 1px solid #dee2e6; padding: 10px; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="text-center my-4">📄 Fiche de Candidat FSMENUM</h2>

        <div class="section-title">Informations personnelles</div>
        <div class="content-box">
            <p><strong>Nom :</strong> {{$user['name']}}</p>
            <p><strong>Prénom :</strong> {{$user['name']}}</p>
            <p><strong>Email :</strong> {{$user['email']}}</p>
            <p><strong>Téléphone :</strong> </p>
            <p><strong>Adresse :</strong> </p>
        </div>

        <div class="section-title">Formation</div>
        <div class="content-box">
            <p><strong>Années d'études :</strong> </p>
            <p><strong>Diplômes :</strong> </p>
        </div>

        <div class="section-title">Expériences professionnelles</div>
        <div class="content-box">
            <p><strong>Entreprises :</strong> </p>
            <p><strong>Durée :</strong> </p>
            <p><strong>Missions :</strong> </p>
        </div>

        <div class="section-title">Compétences</div>
        <div class="content-box">
            <p><strong>Langues parlées :</strong> </p>
            <p><strong>Autres compétences :</strong> </p>
        </div>

        <div class="section-title">Pièces jointes</div>
        <div class="content-box">
            <p></p>
        </div>
    </div>
</body>
</html>
