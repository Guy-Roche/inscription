<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Merci</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css" >
   <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', sans-serif;
        }
        .merci-card {
            max-width: 600px;
            margin: 80px auto;
            padding: 30px;
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            text-align: center;
        }
        .merci-card h1 {
            font-size: 28px;
            margin-bottom: 20px;
        }
        .merci-card p {
            font-size: 16px;
            color: #555;
        }
        .btn-download {
            margin-top: 25px;
        }
    </style>
</head>
<body>
    <div class="merci-card">
        <img src="{{ asset('images/logo-EMSP-1.png') }}" alt="" height="100" alt="Logo EMSP"  class="mb-3">
        <h1>🎉 Merci {{ $candidat->prenoms }} !</h1>
        <p>Votre préinscription à la session 2025 du concours EMSP a été enregistrée avec succès.</p>
        <p>Un email de confirmation vous a été envoyé à <strong>{{ $candidat->email_candidat }}</strong>.</p>
        <p>Vous pouvez télécharger votre fiche de préinscription ci-dessous :</p>
        {{-- <a href="{{ route('admin.downloadpdf', $candidat->id) }}" class="btn btn-primary btn-download">
            📄 Télécharger la fiche PDF
        </a> --}}

        <hr class="my-4">
        <p class="text-muted">Pour toute question, contactez-nous via <a href="mailto:contact@emsp.int">contact@emsp.int</a></p>
    </div>

    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>
 @if(Session::has('message'))
 var type = "{{ Session::get('alert-type','info') }}"
 switch(type){
    case 'info':
    toastr.info(" {{ Session::get('message') }} ");
    break;

    case 'success':
    toastr.success(" {{ Session::get('message') }} ");
    break;

    case 'warning':
    toastr.warning(" {{ Session::get('message') }} ");
    break;

    case 'error':
    toastr.error(" {{ Session::get('message') }} ");
    break; 
 }
 @endif 
</script>
</body>
</html>
