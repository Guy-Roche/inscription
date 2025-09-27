<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Preinscription 2025 </title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="A fully featured admin theme which can be used to build CRM, CMS, etc." name="description" />
    <meta content="Coderthemes" name="author" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('images/favicon.ico') }}">

    <!-- Bootstrap css -->
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- App css -->
    <link href="{{ asset('css/app.min.css') }}" rel="stylesheet" type="text/css" id="app-style" />

    <!-- Plugins css -->
    <link href="{{ asset('libs/mohithg-switchery/switchery.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('libs/multiselect/css/multi-select.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('libs/select2/css/select2.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('libs/selectize/css/selectize.bootstrap3.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('libs/bootstrap-touchspin/jquery.bootstrap-touchspin.min.css') }}" rel="stylesheet"
        type="text/css" />

    <link href="{{ asset('css/icons.min.css') }}" rel="stylesheet" type="text/css" />


</head>

<body class="">
    <!-- ============================================================== -->
    <!-- Start Page Content here -->
    <!-- ============================================================== -->
    <div class="container-fluid mb-5">
        <div class="row justify-content-center">
            <!-- Title and image  -->
            <div class="row mt-3">
                <div class="col-12">
                    <div class="text-center">
                        <div class="auth-logo">
                            <a href="index.html" class="logo logo-dark text-center">
                                <span class="logo-lg">
                                    <img src="{{ asset('images/logo-EMSP-1.png') }}" alt="" height="100">
                                </span>
                            </a>
                        </div>
                        <h3 class="mb-3 text-uppercase"> <u> Formulaire de Préinscription </u></h3>
                        <p class="text-muted"> Toutes les informations fournies devront être exactes sinon
                            l'intéressé(e) sera éliminé(e) d'office.<br /> Le document d'attestation de réussite ou
                            rélevé de notes du baccalauréat devra être scanné <br>
                            et joint au format PDF avec une taille maximale de 3 Mo.</p>
                        <p>
                            <span class="text-danger"><strong>Champ obligatoire *</strong></span>
                        </p>
                        {{-- @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif --}}


                    </div>

                </div><!-- end col -->
            </div>
            <!-- Title and image end row -->
            <form action="{{ route('admin.savecandidature') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <!-- left bloc col -->
                    <div class="col-lg-6">
                        <!--  card identité candidat -->
                        <div class="card">
                            <div class="card-body">
                                <h5 class="text-uppercase bg-light p-2 mt-0 mb-3">IDENTITÉ DU CANDIDAT</h5>

                                <div class="mb-3">
                                    <label for="nom" class="form-label">Nom <span
                                            class="text-danger">*</span></label>
                                    <input type="text" id="nom" name="nom" class="form-control"
                                        placeholder="Kouadio" value="{{ old('nom') }}" required>
                                    @error('nom')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="prenoms" class="form-label">Prénoms <span
                                            class="text-danger">*</span></label>
                                    <input type="text" id="prenoms" name="prenoms" class="form-control"
                                        placeholder="Kouadio Jean" value="{{ old('prenoms') }}" required>
                                    @error('prenoms')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="date-naissance" class="form-label">Date de Naissance <span
                                            class="text-danger">*</span></label><br>
                                    <span class="text-danger">Âge maximum pour le concours est de 23 ans au <strong>31
                                            Décembre 2025</strong></span>
                                    <input type="date" id="date-naissance" name="date_naissance" class="form-control"
                                        placeholder="01/01/2002" min="2002-01-01" max="2012-12-31" required
                                        value="{{ old('date_naissance') }}">
                                    @error('date_naissance')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror

                                </div>
                                <div class="mb-3">
                                    <label for="lieu-naissance" class="form-label">Lieu de Naissance <span
                                            class="text-danger">*</span></label>
                                    <input type="text" id="lieu-naissance" name="lieu_naissance"
                                        class="form-control" placeholder="Paris, France" required
                                        value="{{ old('lieu_naissance') }}">
                                    @error('lieu_naissance')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="mb-2">Sexe <span class="text-danger">*</span></label>
                                    <br />
                                    <div class="d-flex flex-wrap">
                                        <div class="form-check me-2 form-check-blue">
                                            <input class="form-check-input" type="radio" name="sexe"
                                                value="Masculin" id="inlineRadio1"
                                                {{ old('sexe', 'M') == 'M' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="inlineRadio1">Masculin</label>
                                        </div>
                                        <div class="form-check me-2 form-check-blue">
                                            <input class="form-check-input" type="radio" name="sexe"
                                                value="F" id="inlineRadio2"
                                                {{ old('sexe') == 'F' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="inlineRadio2">Féminin</label>
                                        </div>
                                    </div>
                                    @error('sexe')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>


                                <div class="mb-3">
                                    <label for="candidat" class="form-label">Nationalité (Pays d'origine)
                                        <span class="text-danger">*</span></label>
                                    <select class="form-control select2" id="nationalite" name="nationalite"
                                        onchange="toggleAutreInput()" required>
                                        <option value="">Choisir une nationalité</option>
                                        <option value="Bénin" {{ old('nationalite') == 'Bénin' ? 'selected' : '' }}>
                                            Béninoise
                                        </option>
                                        <option value="Burkina"
                                            {{ old('nationalite') == 'Burkina' ? 'selected' : '' }}>Burkinabé
                                        </option>
                                        <option value="RCI" {{ old('nationalite') == 'RCI' ? 'selected' : '' }}>
                                            Ivoirienne
                                        </option>
                                        <option value="Mali" {{ old('nationalite') == 'Mali' ? 'selected' : '' }}>
                                            Malienne</option>
                                        <option value="Mauritanie"
                                            {{ old('nationalite') == 'Mauritanie' ? 'selected' : '' }}>Mauritanienne
                                        </option>
                                        <option value="Niger" {{ old('nationalite') == 'Niger' ? 'selected' : '' }}>
                                            Nigérienne
                                        </option>
                                        <option value="Sénégal"
                                            {{ old('nationalite') == 'Sénégal' ? 'selected' : '' }}>Sénégalaise
                                        </option>
                                        <option value="Togo" {{ old('nationalite') == 'Togo' ? 'selected' : '' }}>
                                            Togolaise
                                        </option>
                                        <option value="Autre"
                                            {{ old('nationalite') == 'Autre Nationalite' ? 'selected' : '' }}>Autre
                                            Nationalité</option>
                                    </select>
                                    @error('nationalite')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="mb-3" id="autre_nat" style="display: none;">
                                    <label for="autre_nationalite">Autre Nationalité <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="autre_nationalite"
                                        placeholder="Veuillez entrer votre pays d'origine" name="autre_nationalite"
                                        value="{{ old('autre_nationalite') }}">
                                    @error('autre_nationalite')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="phone_candidat">Téléphone du candidat <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="phone_candidat"
                                        placeholder="Enter votre numéro de téléphone" name="phone_candidat" required
                                        value="{{ old('phone_candidat') }}">
                                    @error('phone_candidat')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="email_candidat">Email du candidat <span
                                            class="text-danger">*</span></label>
                                    <input type="email" class="form-control" id="email_candidat"
                                        placeholder="Enter votre email" name="email_candidat" required
                                        value="{{ old('email_candidat') }}">
                                    @error('email_candidat')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                            </div>
                        </div> <!--  fin card identité candidat -->
                        <!--  card infos tuteur -->
                        <div class="card">
                            <div class="card-body">
                                <h5 class="text-uppercase mt-0 mb-3 bg-light p-2">INFOS DU TUTEUR/PARENT</h5>

                                <div class="mb-3">
                                    <label for="nom_parent" class="form-label">Nom et Prénoms du Parent/Tuteur<span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="nom_parent" name="nom_parent"
                                        placeholder="Enter le nom du tuteur/parent" value="{{ old('nom_parent') }}">
                                    @error('nom_parent')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="phone_parent" class="form-label">Téléphone du Parent/Tuteur<span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="phone_parent" name="phone_parent"
                                        placeholder="Enter le numéro de téléphone du tuteur/parent"
                                        value="{{ old('phone_parent') }}">
                                    @error('phone_parent')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="email_parent" class="form-label">Email Parent/Tuteur</label>
                                    <input type="email" class="form-control" id="email_parent" name="email_parent"
                                        placeholder="Enter l'email du tuteur/parent"
                                        value="{{ old('email_parent') }}">
                                    @error('email_parent')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                            </div>
                        </div> <!-- end card info tuteur-->

                        <!--  card cursus candidat -->
                        <div class="card">
                            <div class="card-body">
                                <h5 class="text-uppercase mt-0 mb-3 bg-light p-2">CURSUS DU CANDIDAT</h5>


                                <div class="mb-3">
                                    <label class="mb-2">Type de Candidat au Bac <span
                                            class="text-danger">*</span></label>
                                    <br />
                                    <div class="d-flex flex-wrap">
                                        <div class="form-check me-2 form-check-blue">
                                            <input class="form-check-input" type="radio" name="bac_type"
                                                value="Officiel" id="radioOfficiel"
                                                {{ old('bac_type', 'Officiel') === 'Officiel' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="radioOfficiel">Officiel</label>
                                        </div>
                                        <div class="form-check me-2 form-check-blue">
                                            <input class="form-check-input" type="radio" name="bac_type"
                                                value="Libre" id="radioLibre"
                                                {{ old('bac_type') === 'Libre' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="radioLibre">Libre</label>
                                        </div>
                                    </div>
                                    @error('bac_type')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="mb-3" id="inputMat" style="display: block;">
                                    <label for="matricule" class="form-label">Matricule Scolaire<span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="matricule" name="matricule"
                                        placeholder="Enter le numéro de table" value="{{ old('matricule') }}">
                                    @error('matricule')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="mb-3" id="inputNumTable" style="display: none;">
                                    <label for="num_table" class="form-label">Numéro de Table</label>
                                    <input type="text" class="form-control" id="num_table" name="num_table"
                                        placeholder="Enter le numéro de table" value="{{ old('num_table') }}">
                                    @error('num_table')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="etablissement_origine" class="form-label">Etablissement d'origine<span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="etablissement_origine"
                                        name="etablissement_origine" placeholder=""
                                        value="{{ old('etablissement_origine') }}">
                                    @error('etablissement_origine')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="centre_composition" class="form-label">Centre de composition au
                                        BAC<span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="centre_composition"
                                        name="centre_composition" placeholder="" required
                                        value="{{ old('centre_composition') }}">
                                    @error('centre_composition')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="mb-3" id="inputMG" style="display: block;">
                                    <label for="moyenne_gen" class="form-label">Moyenne Générale Annuelle (MGA) /
                                        20<span class="text-danger">*</span></label>
                                    <input inputmode="decimal" pattern="^\d{1,2}([,.]\d{1,2})?$" placeholder="Ex: 10.35"
                                        class="form-control" oninput="this.value = this.value.replace(/[^0-9.]/g, '')"
                                        id="moyenne_gen" name="moyenne_gen" placeholder="EX : 17.75" step="0.01"
                                        min="0" max="20" value="{{ old('moyenne_gen') }}">
                                    @error('moyenne_gen')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="session" class="form-label">Session<span
                                            class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="session" name="session"
                                        value="2025" readonly>
                                </div>
                                {{-- <div class="mb-3">
                                    <label for="serie_bac" class="form-label">Série BAC Côte d'Ivoire <span
                                            class="text-danger">*</span></label>
                                    <select class="form-control select2" id="serie_bac" name="serie_bac" required>
                                        <option>Veuillez choisir une série</option>
                                        <option value="A1" {{ old('serie_bac') === 'A1' ? 'selected' : '' }}>A1
                                        </option>
                                        <option value="A2" {{ old('serie_bac') === 'A2' ? 'selected' : '' }}>A2
                                        </option>
                                        <option value="B" {{ old('serie_bac') === 'B' ? 'selected' : '' }}>B
                                        </option>
                                        <option value="C" {{ old('serie_bac') === 'C' ? 'selected' : '' }}>C
                                        </option>
                                        <option value="D" {{ old('serie_bac') === 'D' ? 'selected' : '' }}>D
                                        </option>
                                        <option value="E" {{ old('serie_bac') === 'E' ? 'selected' : '' }}>E
                                        </option>
                                        <option value="F" {{ old('serie_bac') === 'F' ? 'selected' : '' }}>F
                                        </option>
                                        <option value="G1" {{ old('serie_bac') === 'G1' ? 'selected' : '' }}>G1
                                        </option>
                                        <option value="G2" {{ old('serie_bac') === 'G2' ? 'selected' : '' }}>G2
                                        </option>
                                        <option value="BT" {{ old('serie_bac') === 'BT' ? 'selected' : '' }}>BT
                                        </option>
                                    </select>
                                    @error('serie_bac')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div> --}}
                                <div class="mb-3">
                                    <label for="serie_bac" class="form-label" id="label-serie-bac">Série BAC Côte
                                        d'Ivoire <span class="text-danger">*</span></label>
                                    <select class="form-control select2" id="serie_bac" name="serie_bac">
                                        <option value="">Veuillez choisir une série</option>
                                        {{-- Les options seront injectées par JS --}}
                                    </select>
                                    @error('serie_bac')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="mb-2">Mention <span class="text-danger">*</span></label>
                                    <br />
                                    <div class="d-flex flex-wrap">
                                        <div class="form-check me-2 form-check-blue">
                                            <input class="form-check-input" type="radio" name="mention_bac"
                                                value="Passable" id="inlineRadio1"
                                                {{ old('mention_bac', 'Passable') == 'Passable' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="inlineRadio1">Passable</label>
                                        </div>
                                        <div class="form-check me-2 form-check-blue">
                                            <input class="form-check-input" type="radio" name="mention_bac"
                                                value="Assez Bien" id="inlineRadio2"
                                                {{ old('mention_bac') == 'Assez Bien' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="inlineRadio2">Assez Bien</label>
                                        </div>
                                        <div class="form-check me-2 form-check-blue">
                                            <input class="form-check-input" type="radio" name="mention_bac"
                                                value="Bien" id="inlineRadio3"
                                                {{ old('mention_bac') == 'Bien' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="inlineRadio3">Bien</label>
                                        </div>
                                        <div class="form-check me-2 form-check-blue">
                                            <input class="form-check-input" type="radio" name="mention_bac"
                                                value="Très Bien" id="inlineRadio4"
                                                {{ old('mention_bac') == 'Très Bien' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="inlineRadio4">Très Bien</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="tuteur-email" class="form-label">Total de points obténus<span
                                            class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="total_points" name="total_points"
                                        placeholder="" value="{{ old('total_points') }}">
                                    @error('total_points')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                            </div>
                        </div> <!--  end card cursus candidat -->
                    </div> <!-- left bloc end col -->

                    <!--  Bloc roght  -->
                    <div class="col-lg-6">
                        <!--  card moyenne candidat -->
                        <div class="card">
                            <div class="card-body">
                                <h5 class="text-uppercase mt-0 mb-3 bg-light p-2">MOYENNES ANNUELLES DE CLASSE ET NOTES
                                    OBTENUES AU BAC</h5>

                                <div class="mb-3" id="input_moy_class_fr" style="display: block;">
                                    <label for="moy_class_fr" class="form-label">Moyenne de classe en Français /
                                        20<span class="text-danger">*</span></label>
                                    <input inputmode="decimal" pattern="^\d{1,2}([,.]\d{1,2})?$" placeholder="Ex: 10.35"
                                        class="form-control" oninput="this.value = this.value.replace(/[^0-9.]/g, '')"
                                        id="moy_class_fr" name="moy_class_fr" 
                                        value="{{ old('moy_class_fr') }}">
                                    @error('moy_class_fr')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="mb-3" id="input_moy_class_en" style="display: block;">
                                    <label for="moy_class_en" class="form-label">Moyenne de classe en Anglais /
                                        20<span class="text-danger">*</span></label>
                                    <input inputmode="decimal" pattern="^\d{1,2}([,.]\d{1,2})?$" placeholder="Ex: 10.35"
                                        class="form-control" oninput="this.value = this.value.replace(/[^0-9.]/g, '')"
                                        id="moy_class_en" name="moy_class_en" 
                                        value="{{ old('moy_class_en') }}">
                                    @error('moy_class_en')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="mb-3" id="input_moy_class_maths" style="display: block;">
                                    <label for="moy_class_maths" class="form-label">Moyenne de classe en Maths /
                                        20<span class="text-danger">*</span></label>
                                    <input inputmode="decimal" pattern="^\d{1,2}([,.]\d{1,2})?$" placeholder="Ex: 10.35"
                                        class="form-control" oninput="this.value = this.value.replace(/[^0-9.]/g, '')"
                                        id="moy_class_maths" name="moy_class_maths" 
                                        value="{{ old('moy_class_maths') }}">
                                    @error('moy_class_maths')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="note_bac_fr" class="form-label">Note au Bac en Français Ecrit ou Oral
                                        / 20<span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="note_bac_fr" name="note_bac_fr"
                                        placeholder="" required value="{{ old('note_bac_fr') }}">
                                    @error('note_bac_fr')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="note_bac_en" class="form-label">Note au Bac en Anglais Ecrit ou Oral /
                                        20<span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="note_bac_en" name="note_bac_en"
                                        placeholder="" required value="{{ old('note_bac_en') }}">
                                    @error('note_bac_en')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="note_bac_maths" class="form-label">Note au BAC en maths / 20<span
                                            class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="note_bac_maths"
                                        name="note_bac_maths" placeholder="" required
                                        value="{{ old('note_bac_maths') }}">
                                    @error('note_bac_maths')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                            </div>
                        </div> <!--  end card moyenne candidat -->

                        <!--  card specialités candidat -->
                        <div class="card">
                            <div class="card-body">
                                <h5 class="text-uppercase mt-0 mb-3 bg-light p-2">ORDRE DE PRÉFÉRENCE POUR CHACUNE DES
                                    (5) SPÉCIALITÉS</h5>
                                <p class="text-muted font-13 text-danger"><span class="text-danger">Veuillez
                                        Veuillez sélectionner chaque spécialité par ordre de préférence</span>
                                </p>

                                <label for="specialites" class="form-label">Préférences Spécialités <span
                                        class="text-danger">*</span></label>
                                <select class="form-control select2-multiple" name="specialites[]" required
                                    data-toggle="select2" data-width="100%" multiple="multiple"
                                    data-placeholder="Choose ...">
                                    <option value="">Veuillez choisir une valeur dans la liste</option>
                                    <option value="Logistique et Numérique"
                                        {{ in_array('Logistique et Numérique', old('specialites', [])) ? 'selected' : '' }}>
                                        Logistique et Numérique</option>
                                    <option value="Finance Digitale"
                                        {{ in_array('Finance Digitale', old('specialites', [])) ? 'selected' : '' }}>
                                        Finance Digitale</option>
                                    <option value="Marketing Digital"
                                        {{ in_array('Marketing Digital', old('specialites', [])) ? 'selected' : '' }}>
                                        Marketing Digital</option>
                                    <option value="Digitalisation des Services"
                                        {{ in_array('Digitalisation des Services', old('specialites', [])) ? 'selected' : '' }}>
                                        Digitalisation des Services</option>
                                    <option value="GARE"
                                        {{ in_array('GARE', old('specialites', [])) ? 'selected' : '' }}>
                                        Gestion des Activités Réglementées de l'Économie</option>

                                </select>
                                @error('specialites')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror

                            </div>
                        </div> <!--  end card specialités candidat -->

                        <!--  card files -->
                        <div class="card">
                            <div class="card-body">
                                <h5 class="text-uppercase mt-0 mb-3 bg-light p-2">TELECHARGER FICHIERS</h5>

                                <div class="mb-3">
                                    <label for="example-fileinput" class="form-label">Photo du Candidat <span
                                            class="text-danger">*</span></label><br>
                                    <span class="text-danger">Veuillez télécharger une photo d'identité de dimension
                                        minimale de 100 px avec une taille ≤ 2Mo
                                    </span>
                                    <input type="file" id="example-fileinput" class="form-control"
                                        name="photo_candidat" required value="{{ old('photo_candidat') }}">
                                    @error('photo_candidat')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror

                                </div>

                                <div class="mb-3">
                                    <label for="example-fileinput" class="form-label">Relevé de notes BAC(Collante)
                                        <span class="text-danger">*</span></label><br>
                                    <span class="text-danger">01 seul document (collante) à joindre au format PDF ou
                                        JPG dont la taille n'excède pas 3 Mo ( < 3Mo)</span>
                                            <input type="file" id="example-fileinput" class="form-control"
                                                name="releve_bac" required value="{{ old('releve_bac') }}">
                                            @error('releve_bac')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror

                                </div>
                            </div>
                        </div> <!-- end card files -->


                        <!--  card sources infos -->
                        <div class="card">
                            <div class="card-body">
                                <h5 class="text-uppercase mt-0 mb-3 bg-light p-2">VOS SOURCES D'INFORMATION</h5>
                                <p class="text-muted font-13 text-danger"><span class="text-danger"><strong> Comment
                                            avez-vous été informé(e) ? </strong>Possibilité de cocher plusieurs sources
                                        d'information </span> </p>

                                <label for="sources" class="form-label">Liste des canaux <span
                                        class="text-danger">*</span></label>



                                <div class="form-check mb-3 form-check-blue">
                                    <input class="form-check-input" type="checkbox" name="sources[]"
                                        value="Affichage" id="affichage"
                                        {{ in_array('Affichage', old('sources', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="affichage">Affichage</label>
                                </div>
                                <div class="form-check mb-3 form-check-blue">
                                    <input class="form-check-input" type="checkbox" name="sources[]"
                                        value="Prospectus" id="prospectus"
                                        {{ in_array('Prospectus', old('sources', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="prospectus">Prospectus</label>
                                </div>
                                <div class="form-check mb-3 form-check-blue">
                                    <input class="form-check-input" type="checkbox" name="sources[]"
                                        value="Presse écrite" id="presse"
                                        {{ in_array('Presse écrite', old('sources', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="presse">Presse écrite</label>
                                </div>
                                <div class="form-check mb-3 form-check-blue">
                                    <input class="form-check-input" type="checkbox" name="sources[]" value="TV"
                                        id="tv" {{ in_array('TV', old('sources', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="tv">TV</label>
                                </div>
                                <div class="form-check mb-3 form-check-blue">
                                    <input class="form-check-input" type="checkbox" name="sources[]" value="Radio"
                                        id="radio" {{ in_array('Radio', old('sources', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="radio">Radio</label>
                                </div>
                                <div class="form-check mb-3 form-check-blue">
                                    <input class="form-check-input" type="checkbox" name="sources[]" value="Salons"
                                        id="salons" {{ in_array('Salons', old('sources', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="salons">Salons</label>
                                </div>
                                <div class="form-check mb-3 form-check-blue">
                                    <input class="form-check-input" type="checkbox" name="sources[]"
                                        value="Site web" id="siteweb"
                                        {{ in_array('Site web', old('sources', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="siteweb">Site web</label>
                                </div>
                                <div class="form-check mb-3 form-check-blue">
                                    <input class="form-check-input" type="checkbox" name="sources[]"
                                        value="Réseaux Sociaux" id="reseaux"
                                        {{ in_array('Réseaux Sociaux', old('sources', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="reseaux">Réseaux Sociaux</label>
                                </div>
                                <div class="form-check mb-3 form-check-blue">
                                    <input class="form-check-input" type="checkbox" name="sources[]"
                                        value="Moteurs de recherche" id="moteurs"
                                        {{ in_array('Moteurs de recherche', old('sources', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="moteurs">Moteurs de recherche</label>
                                </div>
                                <div class="form-check mb-3 form-check-blue">
                                    <input class="form-check-input" type="checkbox" name="sources[]"
                                        value="Applications sur mobile" id="apps"
                                        {{ in_array('Applications sur mobile', old('sources', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="apps">Applications sur mobile</label>
                                </div>
                                <div class="form-check mb-3 form-check-blue">
                                    <input class="form-check-input" type="checkbox" name="sources[]"
                                        value="Bouche-à-oreille" id="bouche"
                                        {{ in_array('Bouche-à-oreille', old('sources', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="bouche">Bouche-à-oreille</label>
                                </div>
                                <div class="form-check mb-3 form-check-blue">
                                    <input class="form-check-input" type="checkbox" name="sources[]"
                                        value="Whatsapp" id="whatsapp"
                                        {{ in_array('Whatsapp', old('sources', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="whatsapp">Whatsapp</label>
                                </div>
                                <div class="form-check mb-3 form-check-blue">
                                    <input class="form-check-input" type="checkbox" name="sources[]" value="SMS"
                                        id="sms" {{ in_array('SMS', old('sources', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="sms">SMS</label>
                                </div>
                                <div class="form-check mb-3 form-check-blue">
                                    <input class="form-check-input" type="checkbox" name="sources[]" value="Autres"
                                        id="autres" {{ in_array('Autres', old('sources', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="autres">Autres</label>
                                </div>
                                @error('sources')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div> <!-- end card sources infos-->
                        <div class="text-center mb-3">
                            <span class="text-danger">
                                Merci de vérifier toutes vos informations renseignées avant de cliquer sur le bouton
                                <strong> "VALIDER"</strong>.<br>
                                Un email vous sera envoyé pour accuser réception de votre préinscription.
                            </span>
                        </div>
                        <div class="text-center">
                            <button class="btn btn-blue waves-effect waves-light" type="submit">Soumettre</button>
                        </div>

                    </div> <!-- end bloc right -->

                </div>
            </form>
            <!-- end row -->
        </div>




        <!-- ============================================================== -->
        <!-- End Page content -->
        <!-- ============================================================== -->




        <footer class="footer footer-alt mt-5">
            2015 -
            <script>
                document.write(new Date().getFullYear())
            </script> &copy; UBold theme by <a href="" class="text-white-50">Coderthemes</a>
        </footer>
        <script>
            // Si la nationalité n'existe pas
            function toggleAutreInput() {
                const select = document.getElementById('nationalite');
                const autreContainer = document.getElementById('autre_nat');
                autreContainer.style.display = (select.value === 'Autre Nationalite') ? 'block' : 'none';
            }
        </script>

        {{-- masquer certains champs --}}

        <script>
            const radioOfficiel = document.getElementById('radioOfficiel');
            const radioLibre = document.getElementById('radioLibre');

            const inputNumTable = document.getElementById('inputNumTable');
            const inputMat = document.getElementById('inputMat');

            const inputMG = document.getElementById('inputMG');
            const input_moy_class_fr = document.getElementById('input_moy_class_fr');
            const input_moy_class_en = document.getElementById('input_moy_class_en');
            const input_moy_class_maths = document.getElementById('input_moy_class_maths');

            function toggleInputs() {
                if (radioLibre.checked) {
                    inputMat.style.display = 'none';
                    inputMG.style.display = 'none';
                    input_moy_class_fr.style.display = 'none';
                    input_moy_class_en.style.display = 'none';
                    input_moy_class_maths.style.display = 'none';

                    inputNumTable.style.display = 'block';
                } else {
                    inputMat.style.display = 'block';
                    inputMG.style.display = 'block';
                    input_moy_class_fr.style.display = 'block';
                    input_moy_class_en.style.display = 'block';
                    input_moy_class_maths.style.display = 'block';

                    inputNumTable.style.display = 'none';
                }
            }

            // Initial check
            toggleInputs();

            // Event listeners
            radioOfficiel.addEventListener('change', toggleInputs);
            radioLibre.addEventListener('change', toggleInputs);
        </script>
        <!-- Select Serie BAC -->
        <!-- Select Série BAC dynamique -->
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const nationaliteField = document.getElementById('nationalite');
                const serieSelect = document.getElementById('serie_bac');
                const labelSerie = document.getElementById('label-serie-bac');

                const optionsCI = ['A1', 'A2', 'B', 'C', 'D', 'E', 'F', 'G1', 'G2', 'BT'];
                const optionsOther = ['Littéraire', 'Scientifique', 'Tertiaire'];

                function isIvoirienne(nat) {
                    const val = nat.trim().toLowerCase();
                    return val === '' || val === 'rci' || val === 'côte d\'ivoire' || val === 'ivoirienne';
                }

                function populateSerieOptions(options) {
                    serieSelect.innerHTML = '<option value="">Veuillez choisir une série</option>';

                    options.forEach(function(opt) {
                        const option = document.createElement('option');
                        option.value = opt;
                        option.text = opt;

                        if (opt === "{{ old('serie_bac') }}") {
                            option.selected = true;
                        }

                        serieSelect.appendChild(option);
                    });
                }

                function updateSerieBac() {
                    const nat = nationaliteField.value;

                    const options = isIvoirienne(nat) ? optionsCI : optionsOther;
                    const labelText = isIvoirienne(nat) ?
                        'Série BAC Côte d\'Ivoire <span class="text-danger">*</span>' :
                        'Série BAC <span class="text-danger">*</span>';

                    populateSerieOptions(options);
                    labelSerie.innerHTML = labelText;
                }

                nationaliteField.addEventListener('change', updateSerieBac);
                updateSerieBac(); // Initialisation
            });
        </script>

        <!-- End Select Série BAC -->


        <!-- Vendor js -->
        <script src="{{ asset('js/vendor.min.js') }}"></script>
        <script src="{{ asset('libs/selectize/js/standalone/selectize.min.js') }}"></script>
        <script src="{{ asset('libs/mohithg-switchery/switchery.min.js') }}"></script>
        <script src="{{ asset('libs/multiselect/js/jquery.multi-select.js') }}"></script>
        <script src="{{ asset('libs/select2/js/select2.min.js') }}"></script>

        <!-- Init js-->
        <script src="{{ asset('js/pages/form-advanced.init.js') }}"></script>

        <!-- App js -->
        <script src="{{ asset('js/app.min.js') }}"></script>
        <!-- Script JS -->

</body>

</html>
