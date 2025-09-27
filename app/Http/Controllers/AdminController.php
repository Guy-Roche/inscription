<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCandidatRequest;
use App\Http\Requests\StoreUserRequest;
use App\Models\Candidature;
use App\Models\User;
use App\Rules\StrongPassword;
use Carbon\Carbon;
use Dotenv\Util\Str;
use Illuminate\Pagination\LengthAwarePaginator; // ✅ Classe concrète
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules;


class AdminController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index()
    {
        $compteur = 1; // Initialiser un compteur pour numéroter les utilisateurs
        $candidats = Candidature::orderByDesc('total_points')->take(10)->get(); // Récupérer toutes les candidatures
        // 📊 Statistiques globales
        $totalMasculins = Candidature::where('sexe', 'M')->count();
        $totalFeminins = Candidature::where('sexe', 'F')->count();
        $parNationalite = Candidature::select('nationalite', DB::raw('count(*) as total'))
            ->groupBy('nationalite')
            ->orderByDesc('total')
            ->get();

        $parSerie = Candidature::select('serie_bac', DB::raw('count(*) as total'))
            ->groupBy('serie_bac')
            ->orderByDesc('total')
            ->get();

        return view('admin.index')->with('compteur', $compteur)
            ->with('candidats', $candidats)
            ->with('totalMasculins', $totalMasculins)
            ->with('totalFeminins', $totalFeminins)
            ->with('parNationalite', $parNationalite)
            ->with('parSerie', $parSerie);
    }

    // // Display the welcome page for the admin.
    // public function welcome()
    // {
    //     return view('welcome');
    // }

    /**
     * Handle admin logout.
     */
    public function destroy(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        $notification = array(
            'message' => 'Utilisateur déconnecté avec succès',
            'alert-type' => 'success'
        );

        return redirect('/login')->with($notification);
    }

    //utilisateurs
    public function utilisateurs()
    {
        //commentaire en francais
        // Récupérer tous les utilisateurs de la base de données


        $compteur = 1; // Initialiser un compteur pour numéroter les utilisateurs
        // Vous pouvez également utiliser la pagination ou toute autre méthode pour limiter le nombre d'utilisateurs affichés
        // Par exemple, vous pouvez utiliser User::paginate(10) pour afficher 10 utilisateurs par page
        $users = User::paginate(10); // Assuming you have a User model to fetch users
        return view('admin.users')
            ->with('users', $users)
            ->with('compteur', $compteur);
    }

    // Afficher le formulaire d'ajout d'utilisateur
    public function adduser()
    {
        return view('admin.adduser');
    }

    // Enregistrer un nouvel utilisateur
    public function saveuser(StoreUserRequest $request)
    {

        $user = $request->validated();

        $user = new User();
        // $user->name = $request->name;
        // $user->username = $request->username;
        // $user->email = $request->email;
        $user->password = bcrypt($request->password);
        //$user->role = $request->role;
        $user->statut = 0;
        $user->fill($request->validated());

        //dd($user);
        $user->save();
        //envoyer un email de notification
        $notification = array(
            'message' => 'User ajouté avec succès',
            'alert-type' => 'success'
        );

        return redirect()->route('admin.users')->with($notification);
    }

    // Éditer un utilisateur
    public function edituser($id)
    {
        $user = User::findOrFail($id);
        return view('admin.edituser')->with('user', $user);
    }
    //Mise à jour de l'utilisateur
    public function updateuser(Request $request, $id)
    {
        // Valider les données du formulaire
        $request->validate(
            [
                'name' => ['required', 'string', 'max:255'],
                'username' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'lowercase', 'email', 'max:255'],
                'role' => ['nullable', 'string', 'in:admin,user'],
            ],
            [
                'name.required' => 'Le nom est requis.',
                'username.required' => 'Le nom d\'utilisateur est requis.',
                'email.required' => 'L\'adresse e-mail est requise.',
            ]
        );

        $user = User::findOrFail($id);
        $user->name = $request->name;
        $user->username = $request->username;
        $user->email = $request->email;
        $user->role = $request->role;

        if ($request->file('photo')) {

            $this->validate(
                $request,
                [
                    'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'], // Validation de l'image
                ],
                [
                    'photo.required' => 'Veuillez télécharger une image.',
                    'photo.mimes' => 'Le fichier doit être une image de type jpeg, png ou jpg.',
                    'photo.max' => 'L\'image ne doit pas dépasser 2 Mo.',
                ]
            );
            // 📥 Récupération du fichier
            $profileImage = $request->file('photo');

            // 📛 Nom original et extension
            $originalName = $profileImage->getClientOriginalName();
            $nameWithoutExt = pathinfo($originalName, PATHINFO_FILENAME);
            $extension = $profileImage->getClientOriginalExtension();

            // 🆕 Nom unique
            $profileImageName = $nameWithoutExt . '_' . time() . '.' . $extension;

            // 📁 Dossier cible
            $destinationPath = public_path('images/users');

            // 📂 Création du dossier si nécessaire
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true);
            }

            // 🗑️ Suppression de l’ancienne image
            $oldImagePath = $destinationPath . '/' . $user->photo;
            if (File::exists($oldImagePath)) {
                File::delete($oldImagePath);
            }

            // 📤 Déplacement du nouveau fichier
            $profileImage->move($destinationPath, $profileImageName);

            // 🖊️ Mise à jour du modèle
            $user->photo = $profileImageName;
        }

        $user->update();

        $notification = array(
            'message' => 'Infos utilisateur mis à jour avec succès',
            'alert-type' => 'success'
        );

        return redirect()->route('admin.users')->with($notification);
    }

    //Page de réinitialisation du mot de passe
    public function resetpassword($id)
    {
        $user = User::findOrFail($id);
        return view('admin.resetpassword')->with('user', $user);
    }

    //Mise à jour du mot de passe
    public function updatepassword(Request $request, $id)
    {
        $user = User::findOrFail($id);

        // Valider les données du formulaire
        $request->validate(
            [
                'oldpassword' => 'required',
                'newpassword' => ['required', 'string', 'confirmed', new StrongPassword()],
            ],
            [
                'oldpassword.required' => 'L\'ancien mot de passe est requis.',
                'newpassword.required' => 'Le mot de passe est requis.',
                'newpassword.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
            ]
        );
        //Ancien mot de passe
        $hashedPassword = $user->password;

        // Vérifier l'ancien mot de passe
        if (Hash::check($request->oldpassword, $hashedPassword)) {
            // Mettre à jour le mot de passe
            $user->password = bcrypt($request->newpassword);
            $user->update();

            $notification = array(
                'message' => 'Mot de passe mis à jour avec succès',
                'alert-type' => 'success'
            );
        } else {
            // Ancien mot de passe incorrect
            $notification = array(
                'message' => 'Échec de la mise à jour du mot de passe',
                'alert-type' => 'error'
            );
        }
        return redirect()->route('admin.users')->with($notification);
    }

    //Activation ou désactivation d'un utilisateur
    public function lockuser($id)
    {
        $user = User::findOrFail($id);
        $user->statut = 0;
        $user->update();

        $notification = array(
            'message' => 'Utilisateur désactivé avec succès',
            'alert-type' => 'success'
        );

        return redirect()->route('admin.users')->with($notification);
    }

    //Réactivation d'un utilisateur
    public function unlockuser($id)
    {
        $user = User::findOrFail($id);
        $user->statut = 1;
        $user->update();

        $notification = array(
            'message' => 'Utilisateur réactivé avec succès',
            'alert-type' => 'success'
        );

        return redirect()->route('admin.users')->with($notification);
    }
    //Suppression d'un utilisateur
    public function deleteuser($id)
    {
        $user = User::findOrFail($id);
        // Vérifier si l'utilisateur est l'administrateur
        if ($user->id == auth()->id()) {
            $notification = array(
                'message' => 'Vous ne pouvez pas supprimer cet utilisateur',
                'alert-type' => 'error'
            );
            return redirect()->route('admin.users')->with($notification);
        } else {
            // Supprimer la photo de l'utilisateur
            $oldImagePath = public_path('images/utilisateurs/photos/' . $user->photo);
            if (File::exists($oldImagePath)) {
                File::delete($oldImagePath);
            }
            $user->delete();
            $notification = array(
                'message' => 'Utilisateur supprimé avec succès',
                'alert-type' => 'success'
            );

            return redirect()->route('admin.users')->with($notification);
        }
    }

    // Liste des candidats
    public function candidats()
    {
        $compteur = 1;
        $candidats = Candidature::paginate(15);
        return view('admin.candidats')->with('candidats', $candidats)->with('compteur', $compteur);
    }

    // Fiche candidat
    public function fichecandidat($id)
    {
        //dateGeneration = now()->format('d/m/Y à H:i');
        $candidat = Candidature::findOrFail($id);
        return view('pdf.pdf_candidat')
            ->with('candidat', $candidat);
    }

    //édition d'un candidat
    public function editcandidature($id)
    {
        $candidat = Candidature::findOrFail($id);
        // Convertir les JSON en tableaux PHP
        return view('admin.edit_candidat')->with('candidat', $candidat);
    }

    // Mise à jour d'un candidat
    public function updatecandidature(StoreCandidatRequest $request, $id)
    {
        $candidate = Candidature::findOrFail($id);

        // Remplir les champs du modèle Candidature avec les données validées
        $candidate->fill($request->validated());
        //Si une photo est téléchargée
        if ($request->file('photo_candidat')) {
            // Validate the uploaded file
            $request->validate(
                [
                    'photo_candidat' => 'required|image|mimes:jpeg,png,jpg|max:2048',
                ],
                [
                    'photo_candidat.required' => 'Veuillez télécharger une image.',
                    'photo_candidat.image' => 'Le fichier doit être une image.',
                    'photo_candidat.mimes' => 'L\'image doit être au format jpeg, png ou jpg.',
                    'photo_candidat.max' => 'L\'image ne doit pas dépasser 2 Mo.',
                ]
            );
            // 📥 Récupération du fichier
            $candidateImage = $request->file('photo_candidat');

            // 📛 Nom original et extension
            $extension = $candidateImage->getClientOriginalExtension();
            $candidateImageName = $candidate->numero_candidat . '.' . $extension;

            // 📁 Dossier cible
            $destinationPath = public_path('images/candidats/photos');

            // 📂 Création du dossier si nécessaire
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true);
            }

            // 🗑️ Suppression de l’ancienne image si elle existe
            $oldImagePath = $destinationPath . '/' . $candidate->photo_candidat;
            if ($candidate->photo_candidat && File::exists($oldImagePath)) {
                File::delete($oldImagePath);
            }

            // 📤 Déplacement du nouveau fichier
            $candidateImage->move($destinationPath, $candidateImageName);

            // 🖊️ Mise à jour du modèle
            $candidate->photo_candidat = $candidateImageName;
        }

        //Si un rélévé est chargé
        if ($request->file('releve_bac')) {
            // Validate the uploaded file
            $request->validate(
                [
                    'releve_bac' => 'required|file|mimes:pdf|max:3072',
                ],
                [
                    'releve_bac.file' => 'Le relevé de notes doit être un fichier.',
                    'releve_bac.mimes' => 'Le relevé de notes doit être au format PDF.',
                    'releve_bac.max' => 'Le relevé de notes ne doit pas dépasser 3 Mo.',
                ]
            );

            // 📥 Fichier uploadé
            $candidateReleve = $request->file('releve_bac');

            // 🧾 Extension et nom personnalisé
            $extension = $candidateReleve->getClientOriginalExtension();
            $customName = $candidate->numero_candidat . '.' . $extension;

            // 📁 Dossier cible dans public/images/candidats/releves/
            $destinationFolder = public_path('images/candidats/releves');

            // 📂 Création du dossier si nécessaire
            if (!File::exists($destinationFolder)) {
                File::makeDirectory($destinationFolder, 0755, true);
            }

            // 🗑️ Suppression de l'ancien fichier si présent
            $oldFilePath = $destinationFolder . '/' . $candidate->releve_bac;
            if ($candidate->releve_bac && File::exists($oldFilePath)) {
                File::delete($oldFilePath);
            }

            // 🚚 Déplacement du nouveau fichier
            $candidateReleve->move($destinationFolder, $customName);

            // 📝 Mise à jour du champ en base
            $candidate->releve_bac = $customName;
        }
        // Valider les données du formulaire


        $candidate->update($request->all());

        $notification = array(
            'message' => 'Candidat mis à jour avec succès',
            'alert-type' => 'success'
        );

        return redirect()->route('admin.candidats')->with($notification);
    }

    //supprimer un candidat
    public function deletecandidat($id)
    {
        $candidat = Candidature::findOrFail($id);
        // Supprimer la photo du candidat
        $oldImagePath = public_path('images/candidats/photos/' . $candidat->photo_candidat);
        if (File::exists($oldImagePath)) {
            File::delete($oldImagePath);
        }
        // Supprimer le relevé de notes du candidat
        $oldRelevePath = public_path('images/candidats/releves/' . $candidat->releve_bac);
        if (File::exists($oldRelevePath)) {
            File::delete($oldRelevePath);
        }
        $candidat->delete();
        $notification = array(
            'message' => 'Candidat supprimé avec succès',
            'alert-type' => 'success'
        );
        return redirect()->route('admin.candidats')->with($notification);
    }

    //importer des candidats
    public function importcandidats()
    {
        $compteur = 1; // Initialiser un compteur pour numéroter les candidats
        $candidats = Candidature::paginate(10);
        return view('admin.import_candidats', compact('candidats', 'compteur'));
    }
    //Traitement fichier csv

    public function processcsv(Request $request)
    {
        if (!$request->hasFile('csv_file')) {
            return redirect()->back()->withErrors(['csv_file' => 'Veuillez télécharger un fichier CSV.']);
        }

        $request->validate([
            'csv_file' => 'required|file|mimetypes:text/plain,text/csv,application/csv',
        ], [
            'csv_file.file' => 'Le fichier doit être un fichier.',
            'csv_file.mimetypes' => 'Le fichier doit être au format CSV.',
        ]);

        $file = $request->file('csv_file');
        $path = $file->getRealPath();
        $rawLines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        // 🧠 Détection d'encodage
        $encoding = mb_detect_encoding($rawLines[0] ?? '', ['UTF-8', 'ISO-8859-1', 'Windows-1252'], true) ?: 'Windows-1252';

        // 🔄 Conversion + nettoyage
        $rows = array_map(function ($line) use ($encoding) {
            $converted = mb_convert_encoding($line, 'UTF-8', $encoding);
            // $cleaned = preg_replace('/[\x00-\x1F\x80-\xFF]/u', '', $converted);
            return str_getcsv($converted, ';');
        }, $rawLines);

        // 📦 Vérification du contenu
        if (empty($rows) || !isset($rows[0]) || count($rows[0]) < 2) {
            return redirect()->back()->withErrors(['csv_file' => 'Le fichier CSV est vide ou mal formé.']);
        }

        // 🧩 Extraction des en-têtes
        $header = array_map('trim', $rows[0]);
        unset($rows[0]);

        // 🔗 Association + filtrage
        $validRows = [];
        $invalidRows = [];

        foreach ($rows as $row) {
            if (count($row) === count($header)) {
                $validRows[] = array_combine($header, $row);
            } else {
                $invalidRows[] = $row;
            }
        }

        // 📄 Pagination manuelle
        $page = request()->get('page', 1);
        $perPage = 10;
        $offset = ($page - 1) * $perPage;

        $paginator = new LengthAwarePaginator(
            array_slice($validRows, $offset, $perPage),
            count($validRows),
            $perPage,
            $page,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        // 📊 Statistiques
        $validCount = count($validRows);
        $invalidCount = count($invalidRows);

        session([
            'csv_valid_rows' => $validRows, // ✅ tableau complet
            'csv_invalid_count' => $invalidCount,
        ]);
        return redirect()->route('admin.previewcsv');
    }

    // Afficher les résultats de l'importation
    public function previewcsv(Request $request)
    {
        $validRows = session('csv_valid_rows', []);
        $invalidCount = session('csv_invalid_count', 0);

        $page = $request->get('page', 1);
        $perPage = 20;
        $offset = ($page - 1) * $perPage;

        $paginator = new LengthAwarePaginator(
            array_slice($validRows, $offset, $perPage),
            count($validRows),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );
        session([
            'csv_valid_rows' => $validRows,
            'csv_invalid_count' => $invalidCount,
        ]);

        return view('admin.resultat_import', [
            'data' => $paginator,
            'validCount' => count($validRows),
            'invalidCount' => $invalidCount,
            'compteur' => 1,
        ]);
    }

    //enregistrer les données
    public function savedatas(Request $request)
    {
        $validRows = session('csv_valid_rows', []);
        $invalidCount = session('csv_invalid_count', 0);
        $session = date('Y');
        $prefix = 'FSM' . $session . '-';

        foreach ($validRows as $index => $row) {
            //Verifier si le candidat existe déjà
            $existingCandidate = Candidature::where('email_candidat', $row['Email du Candidat'] ?? null)
                ->where('phone_candidat', $row['Téléphone du Candidat'] ?? null)
                ->first();
            if ($existingCandidate) {
                // Si le candidat existe, on peut mettre à jour ses informations
                $candidate = $existingCandidate;
            } else {
                // Sinon, on crée un nouveau candidat
                $candidate = new Candidature();
                // Génération automatique du numéro de candidat
                $lastNumber = Candidature::where('session', $session)->count() + 1;
                $numeroCandidat = $prefix . str_pad($lastNumber, 5, '0', STR_PAD_LEFT);

                $candidate->numero_candidat = $numeroCandidat;
                $candidate->numero_candidat = $numeroCandidat;
                $candidate->nom = $row['Nom'] ?? null;
                $candidate->prenoms = $row['Prénoms'] ?? null;
                $candidate->annee_naissance = $row['Année de Naissance'] ?? null;

                // Date de Naissance
                $dateNaissance = $row['Date de Naissance'] ?? null;
                if ($dateNaissance && preg_match('/^\d{2}\.\d{2}\.\d{4}$/', $dateNaissance)) {
                    $dateNaissance = \Carbon\Carbon::createFromFormat('d.m.Y', $dateNaissance)->format('Y-m-d');
                }
                //date de création et modification

                if ($row['Date de Creation'] === null) {
                    $candidate->created_at = now();
                } else {
                    $dateRaw = $row['Date de Creation'];

                    // 🧠 Ajouter les secondes manquantes
                    $dateRaw .= ':00';

                    // 🔄 Conversion en objet Carbon
                    $createdAt = Carbon::createFromFormat('d/m/Y H:i:s', $dateRaw);

                    // 🗂️ Affectation au modèle
                    $candidate->created_at = $createdAt;
                    $candidate->updated_at = $createdAt;
                }

                $candidate->date_naissance = $dateNaissance;
                $candidate->lieu_naissance = $row['Lieu de Naissance'] ?? null;
                $candidate->sexe = $row['Sexe'] ?? null;
                $candidate->nationalite = $row["Nationalité (Pays d'origine)"] ?? null;
                $candidate->autre_nationalite = $row['Autre Nationalité'] ?? null;
                $candidate->phone_candidat = $row['Téléphone du Candidat'] ?? null;
                $candidate->email_candidat = $row['Email du Candidat'] ?? null;

                // Tuteur
                $candidate->nom_parent = $row['Nom et Prénoms du Parent/Tuteur'] ?? null;
                $candidate->phone_parent = $row['Téléphone du Parent/Tuteur'] ?? null;
                $candidate->email_parent = $row['Email Parent/Tuteur'] ?? null;

                // Cursus
                $candidate->bac_type = $row['Type de Candidat au Bac'] ?? null;
                $candidate->matricule = $row['Matricule Scolaire'] ?? null;
                $candidate->num_table = $row['Numéro de Table'] ?? null;
                $candidate->etablissement_origine = $row["Etablissement d'Orgine"] ?? null;
                $candidate->centre_composition = $row['Centre de composition au BAC'] ?? null;
                $candidate->moyenne_gen = floatval(str_replace(',', '.', $row['Moyenne Générale Annuelle (MGA) / 20'] ?? 0));
                $candidate->session = $row['Session'] ?? $session;
                $candidate->serie_bac = $row['Série BAC'] ?? null;
                $candidate->mention_bac = $row['Mention'] ?? null;
                $candidate->total_points = intval($row['Total des points obtenus'] ?? 0);
                //$candidate->created_at = $row['created_at'] ?? null;

                // Moyennes et notes
                $candidate->moy_class_fr = floatval(str_replace(',', '.', $row['Moyenne de classe en Français / 20'] ?? 0));
                $candidate->moy_class_en = floatval(str_replace(',', '.', $row['Moyenne de classe en Anglais / 20'] ?? 0));
                $candidate->moy_class_maths = floatval(str_replace(',', '.', $row['Moyenne de classe en Maths / 20'] ?? 0));
                $candidate->note_bac_fr = floatval(str_replace(',', '.', $row['Note au Bac en Français Ecrit ou Oral / 20'] ?? 0));
                $candidate->note_bac_en = floatval(str_replace(',', '.', $row['Note au Bac en Anglais Ecrit ou Oral / 20'] ?? 0));
                $candidate->note_bac_maths = floatval(str_replace(',', '.', $row['Note au Bac en Maths / 20'] ?? 0));

                // Fichiers
                $candidate->photo_candidat = $row['Photo Candidat'] ?? null;
                $candidate->releve_bac = $row['Relevé de notes Bac (Collante)'] ?? null;

                // 🔹 Préférences (1 à 5)
                $prefs = [];
                foreach (['Préférence 1', 'Préférence 2', 'Préférence 3', 'Préférence 4', 'Préférence 5'] as $key) {
                    if (!empty($row[$key]) && is_string($row[$key])) {
                        $prefs[] = trim($row[$key]);
                    }
                }
                $candidate->specialites = json_encode($prefs, JSON_UNESCAPED_UNICODE,true);

                // 🔹 Canaux
                $canaux = explode(',', $row['Liste des canaux'] ?? '');
                $canaux = array_filter(array_map('trim', $canaux), fn($c) => !empty($c));
                $candidate->sources = json_encode($canaux, JSON_UNESCAPED_UNICODE,true);


                $candidate->save();
            }
        }
        //notification
        $notification = array(
            'message' => 'Données importées avec succès',
            'alert-type' => 'success'
        );

        return redirect()->route('admin.candidats')->with($notification);
    }

    //Vider la table candidature
    public function destroycandidats()
    {
        // Supprimer toutes les candidatures
        Candidature::truncate();

        // Notification de succès
        $notification = array(
            'message' => 'Table candidats vidée avec succès',
            'alert-type' => 'success'
        );

        return redirect()->route('admin.candidats')->with($notification);
    }

    //Exporter les candidats csv
public function exportcandidats()
{
    $candidats = Candidature::all();
    $csvFileName = 'candidats_' . date('Ymd_His') . '.csv';

    $headers = [
        "Content-Type" => "text/csv; charset=UTF-8",
        "Content-Disposition" => "attachment; filename=\"$csvFileName\"",
        "Pragma" => "no-cache",
        "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
        "Expires" => "0",
    ];

    return response()->stream(function () use ($candidats) {
        // Nettoyage du buffer pour éviter les caractères parasites
        ob_clean();
        flush();

        $handle = fopen('php://output', 'w');

        // BOM UTF-8 pour Excel
        fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

        // 🔹 En-têtes CSV
        fputcsv($handle, [
            'Date de Création','N°', 'Nom', 'Prénoms', 'Téléphone', 'Email',
            'Nationalité', 'Autre Nationalité', 'Date Naissance', 'Lieu Naissance', 'Sexe',
            'Nom Parent', 'Téléphone Parent', 'Email Parent',
            'Type Bac', 'Matricule', 'Numéro Table', 'Établissement', 'Centre Composition',
            'Session', 'Série Bac', 'Mention Bac', 'Moyenne Générale', 'Total Points',
            'Moyenne de Classe FR', 'Moyenne de Classe EN', 'Moyenne de Classe Maths',
            'Note Bac FR', 'Note Bac EN', 'Note Bac Maths',
            'Spécialités', 'Sources', 'Rélevé Bac'
        ]);

        // 🔸 Données
        foreach ($candidats as $candidat) {
            fputcsv($handle, [
                $candidat->created_at, // N° (ID)
                $candidat->Numero_candidat,
                $candidat->nom,
                $candidat->prenoms,
                $candidat->phone_candidat,
                $candidat->email_candidat,
                $candidat->nationalite,
                $candidat->autre_nationalite,
                optional($candidat->date_naissance)->format('Y-m-d'),
                $candidat->lieu_naissance,
                $candidat->sexe,
                $candidat->nom_parent,
                $candidat->phone_parent,
                $candidat->email_parent,
                $candidat->bac_type,
                $candidat->matricule,
                $candidat->num_table,
                $candidat->etablissement_origine,
                $candidat->centre_composition,
                $candidat->session,
                $candidat->serie_bac,
                $candidat->mention_bac,
                $candidat->moyenne_gen,
                $candidat->total_points,
                $candidat->moy_class_fr,
                $candidat->moy_class_en,
                $candidat->moy_class_maths,
                $candidat->note_bac_fr,
                $candidat->note_bac_en,
                $candidat->note_bac_maths,
                is_array($candidat->specialites) ? implode(' | ', $candidat->specialites) : '',
                is_array($candidat->sources) ? implode(' | ', $candidat->sources) : '',
                $candidat->releve_bac,
            ]);
        }

        fclose($handle);
    }, 200, $headers);
}


}
