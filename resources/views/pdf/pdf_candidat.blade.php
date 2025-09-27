<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Fiche de Préinscription - EMSP</title>
<style>
    body {
    font-size: 11px; /* Avant : 10px */
    font-family: Arial, sans-serif;
    margin: 10px;
    color: #000;
}

.header, .section {
    margin-bottom: 12px;
    padding: 8px;
    border: 1px solid #ddd; /* Nouveau cadre */
    border-radius: 4px;
    background-color: #fff;
}

.logo {
    text-align: center;
}

.logo img {
    height: 60px; /* Avant : 50px */
}

.logo h4 {
    font-size: 16px;
    margin-top: 6px;
    font-weight: bold;
}

.section-title {
    background-color: #f5f5f5;
    padding: 6px 10px; /* Avant : 4px 8px */
    font-weight: bold;
    border-left: 3px solid #007bff;
    margin-bottom: 8px;
    font-size: 13px; /* Avant : 11px */
}

.info {
    margin-bottom: 5px;
    line-height: 1.4;
    font-size: 11px;
}

.label {
    display: inline-block;
    width: 160px; /* Avant : 150px */
    font-weight: bold;
    color: #333;
    font-size: 11px;
}

.footer {
    text-align: center;
    margin-top: 12px;
    font-size: 10px; /* Avant : 9px */
    color: #666;
    border-top: 1px solid #ccc;
    padding-top: 6px;
}

.table-layout {
    display: table;
    width: 100%;
}

.table-row {
    display: table-row;
}

.table-cell {
    display: table-cell;
    vertical-align: top;
    padding: 4px;
}

.table-cell.left {
    width: 75%;
}

.table-cell.right {
    width: 25%;
    text-align: right;
}

.photo img {
    height: 90px; /* Avant : 80px */
    width: auto;
    border: 1px solid #ccc;
    border-radius: 4px;
    object-fit: cover;
}

ol, ul {
    margin: 0;
    padding-left: 20px;
}

ul li, ol li {
    margin-bottom: 4px;
    font-size: 11px;
}

</style>


</head>
<body>
    {{-- Logo + titre --}}
    <div class="header">
        <div class="logo">
            <img src="{{ asset('images/logo-EMSP-1.png') }}" alt="Logo EMSP">
            <h4>FICHE DE PRÉINSCRIPTION – SESSION 2025</h4>
        </div>
    </div>

    {{-- Infos + photo --}}
<div class="section">
    <div class="section-title">Informations du Candidat</div>
    <div class="table-layout">
        <div class="table-row">
            <div class="table-cell left">
                <div class="info"><span class="label">Nom & Prénoms :</span> {{ $candidat->nom }} {{ $candidat->prenoms }}</div>
                <div class="info"><span class="label">Date de Naissance :</span> {{ $candidat->date_naissance }}</div>
                <div class="info"><span class="label">Lieu de Naissance :</span> {{ $candidat->lieu_naissance }}</div>
                <div class="info"><span class="label">Sexe :</span> {{ $candidat->sexe }}</div>
                <div class="info"><span class="label">Nationalité :</span> {{ $candidat->nationalite }}</div>
                <div class="info"><span class="label">Email & Téléphone :</span> {{ $candidat->email_candidat }} | {{ $candidat->phone_candidat }}</div>
                <div class="info"><span class="label">Numéro de fiche :</span> {{ $candidat->numero_candidat }}</div>
            </div>
            <div class="table-cell right photo">
                <img src="{{$candidat->photo_candidat ? asset('images/candidats/photos/' . $candidat->photo_candidat) : asset('storage/candidate/photos/no_image.jpg')}}" alt="Photo du candidat">
            </div>
        </div>
    </div>
</div>

    {{-- Parent/Tuteur --}}
    <div class="section">
        <div class="section-title">Informations du Parent/Tuteur</div>
        <div class="info"><span class="label">Nom & Prénoms :</span> {{ $candidat->nom_parent }}</div>
        <div class="info"><span class="label">Email & Téléphone :</span> {{ $candidat->email_parent }} | {{ $candidat->phone_parent }}</div>
    </div>
    {{-- BAC --}}
    <div class="section">
        <div class="section-title">Informations BAC</div>
        <div class="info"><span class="label">Type de Candidat :</span> {{ $candidat->bac_type }}</div>
        <div class="info"><span class="label">Série :</span> {{ $candidat->serie_bac }}</div>
        <div class="info"><span class="label">Session :</span> {{ $candidat->session }}</div>
        <div class="info"><span class="label">MGA :</span> {{ $candidat->moyenne_gen }}</div>
        <div class="info"><span class="label">Total Points :</span> {{ $candidat->total_points }}</div>
        <div class="info"><span class="label">Mention :</span> {{ $candidat->mention_bac }}</div>
        <div class="info"><span class="label">{{ $candidat->matricule ? 'Matricule' : 'N° de table' }} :</span> {{ $candidat->matricule ?? $candidat->num_table }}</div>
        <div class="info"><span class="label">Centre de Composition :</span> {{ $candidat->centre_composition }}</div>
        <div class="info"><span class="label">Établissement d'origine :</span> {{ $candidat->etablissement_origine }}</div>
    </div>

    {{-- Spécialités --}}
    @php
        $specialites = is_array($candidat->specialites) ? $candidat->specialites : explode(',', trim($candidat->specialites, '[]"'));
        $sources = is_array($candidat->sources) ? $candidat->sources : explode(',', trim($candidat->sources, '[]"'));
    @endphp

    <div class="section">
        <div class="section-title">Choix de Spécialités</div>
        <ol>
            @foreach($specialites as $spec)
                <li>{{ trim($spec) }}</li>
            @endforeach
        </ol>
    </div>

    {{-- Sources --}}
    <div class="section">
        <div class="section-title">Sources d'information</div>
        <ul>
            @foreach($sources as $src)
                <li>{{ trim($src) }}</li>
            @endforeach
        </ul>
    </div>

    {{-- Pièces à fournir --}}
    <div class="section">
        <div class="section-title">Pièces à Fournir</div>
        <ul>
            <li>Fiche de pré-inscription en ligne</li>
            <li>Photocopie CNI / Attestation / Passeport</li>
            <li>Extrait de naissance ou jugement supplétif</li>
            <li>Copie légalisée du BAC ou BT + relevé de notes</li>
            <li>Dernier bulletin de Terminale</li>
            <li>Reçu de paiement (20.000 FCFA)</li>
            <li>Deux photos d’identité couleur fond blanc</li>
        </ul>
    </div>

    {{-- Footer --}}
    <div class="footer">
        Généré le {{ $candidat->created_at->format('d/m/Y H:i') }}
    </div>
</body>
</html>
