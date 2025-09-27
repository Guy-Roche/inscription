<?php

namespace App\Http\Controllers;
use App\Http\Requests\StoreCandidatRequest;
use App\Mail\TestEmail;
use App\Models\Candidature;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class CandidateController extends Controller
{
    //
        //inscription method to handle the registration view
    public function index()
    {
        return view('inscription');
    }

    //logout
    //logout function
    public function destroy(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();


        return view('welcome');
    } //End Method

    //function save candidate
    public function savecandidature(StoreCandidatRequest  $request)
    {

        $candidate = $request->validated();
        //Determiner année
        $session = date('Y'); // ex: 2025
        // Génération automatique du numéro de candidat
        $prefix = 'FSM' . $session . '-';

        // Compter les candidatures existantes pour cette session
        $lastNumber = Candidature::where('session', $session)->count() + 1;
        // Format avec zéro-padding (ex: 0001)
        $numeroCandidat = $prefix . time() . $lastNumber;

        //nouvelle candidature
        $candidate = new Candidature();
        $candidate->numero_candidat = $numeroCandidat;
        //recuperer l'année de naissance
        $candidate->annee_naissance = \Carbon\Carbon::parse($request->input('date_naissance'))->format('Y');
        // Remplir le champ session
        $candidate->session = $session;
        //Remplir les moyennes
        $candidate->moyenne_gen = is_numeric(str_replace(',', '.', $request->input('moyenne_gen'))) ? floatval(str_replace(',', '.', $request->input('moyenne_gen'))) : null;
        $candidate->moy_class_fr = is_numeric(str_replace(',', '.', $request->input('moy_class_fr'))) ? floatval(str_replace(',', '.', $request->input('moy_class_fr'))) : null;
        $candidate->moy_class_en = is_numeric(str_replace(',', '.', $request->input('moy_class_en'))) ? floatval(str_replace(',', '.', $request->input('moy_class_en'))) : null;
        $candidate->moy_class_maths = is_numeric(str_replace(',', '.', $request->input('moy_class_maths'))) ? floatval(str_replace(',', '.', $request->input('moy_class_maths'))) : null;
        // Remplir les champs du modèle Candidature avec les données validées
        $candidate->fill($request->validated());


        //charger la photo
        if ($request->file('photo_candidat')) {
        // 1. Récupération du fichier
        $candidateImage = $request->file('photo_candidat');

        // 2. Nom original et extension
        $originalName = $candidateImage->getClientOriginalName();
        $extension = $candidateImage->getClientOriginalExtension();

        // 3. Nom personnalisé basé sur le numéro du candidat
        $candidateImageName = $numeroCandidat . '.' . $extension;

        // 4. Dossier cible
        $destinationPath = public_path('images/candidats/photos');

        // 5. Supprimer l’ancienne image si elle existe
        $oldImagePath = $destinationPath . '/' . $candidate->photo_candidat;
        if ($candidate->photo_candidat) {
            $oldImagePath = $destinationPath . '/' . $candidate->photo_candidat;

            if (File::exists($oldImagePath) && File::isFile($oldImagePath)) {
                File::delete($oldImagePath);
            }
        }


        // 6. Déplacement du fichier
        $candidateImage->move($destinationPath, $candidateImageName);

        // 7. Mise à jour du modèle
        $candidate->photo_candidat = $candidateImageName;

        }

        // Charger le relevé de notes du BAC (document collant)
        if ($request->file('releve_bac')) {
        // 1. Récupération du fichier
        $candidateReleve = $request->file('releve_bac');

        // 2. Nom original et extension
        $extension = $candidateReleve->getClientOriginalExtension();

        // 3. Nom personnalisé basé sur le numéro du candidat
        $candidateReleveName = $numeroCandidat . '.' . $extension;

        // 4. Dossier cible
        $destinationPath = public_path('images/candidats/releves');

        // 5. Supprimer l’ancien fichier si présent
        $oldRelevePath = $destinationPath . '/' . $candidate->releve_bac;
        if ($candidate->releve_bac) {
            $oldRelevePath = $destinationPath . '/' . $candidate->releve_bac;
            if (File::exists($oldRelevePath) && File::isFile($oldRelevePath)) {
            File::delete($oldRelevePath);
        }
        }


        // 6. Déplacement du fichier
        $candidateReleve->move($destinationPath, $candidateReleveName);

        // 7. Mise à jour du modèle
        $candidate->releve_bac = $candidateReleveName;

        }

        $candidate->save();

        $pdfPath = $this->generatePDF($candidate->id);
        Mail::to($candidate->email_candidat)->send(new TestEmail($candidate, $pdfPath));
        // Suppression du fichier PDF dans public/images/pdfs/
        $fullPdfPath = public_path('images/pdfs/fiche_candidat_' . $candidate->numero_candidat . '.pdf');
        if (File::exists($fullPdfPath) && File::isFile($fullPdfPath)) {
            File::delete($fullPdfPath);
        }

        // Redirect or return a response
        $notification = array(
            'message' => 'Product Added Successfully',
            'alert-type' => 'success'
        );
        return redirect()->route('admin.thanks')
            ->with($notification)
            ->with('id', $candidate->id);
    }

    //page de remerciement

    public function thanks()
    {
        $id = session('id');
        $candidat = Candidature::find($id);
        return view('remerciement', compact('candidat'));
    }

    // Génération du PDF
    public function generatePDF(int $candidateId): string
    {
        // 🔍 Récupération du candidat
        $candidat = Candidature::findOrFail($candidateId);

        // 🧾 Nom du fichier PDF
        $fileName = 'fiche_candidat_' . $candidat->numero_candidat . '.pdf';

        // 📁 Dossier cible dans public/images/pdfs/
        $destinationFolder = public_path('images/pdfs');

        // 📂 Création du dossier si nécessaire
        if (!File::exists($destinationFolder)) {
            File::makeDirectory($destinationFolder, 0755, true);
        }

        // 📄 Chemin absolu du fichier PDF
        $absolutePath = $destinationFolder . '/' . $fileName;

        // 🖨️ Génération du PDF à partir de la vue Blade
        $dateGeneration = now()->format('d/m/Y à H:i');
        $pdf = Pdf::loadView('pdf.fiche_candidat', compact('candidat', 'dateGeneration'));

        // 💾 Sauvegarde dans public/images/pdfs/
        $pdf->save($absolutePath);

        // 📎 Retourne le chemin absolu pour l’attachement du mail
        return $absolutePath;

    }

    // Téléchargement du PDF
    public function downloadpdf($id)
    {
        $candidat = Candidature::findOrFail($id);

        $pdf = PDF::loadView('pdf.fiche_candidat', compact('candidat'));

        return $pdf->download("fiche_{$candidat->numero_candidat}.pdf");
    }
}
