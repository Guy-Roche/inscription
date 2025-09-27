<?php

namespace App\Http\Requests;

use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

class StoreCandidatRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nom' => 'required|string|max:100',
            'prenoms' => 'required|string|max:150',
            'date_naissance' => [
                'required',
                'date',
                function ($attribute, $value, $fail) {
                    $annee = Carbon::parse($value)->year;
                    if ($annee < 2002) {
                        $fail('L’année de naissance doit être 2002 ou plus récente.');
                    }
                },
            ],
            'lieu_naissance' => 'required|string|max:100',
            'sexe' => 'required',
            'nationalite' => 'required|string|max:50',
            'autre_nationalite' => 'nullable|string|max:50',
            'phone_candidat' => ['required', 'regex:/^(?:\+225|00225)[0-9]{8,10}$/'],
            'email_candidat' => 'required|email',

            'nom_parent' => 'required|string|max:100',
            'phone_parent' => ['required', 'regex:/^(?:\+225|00225)[0-9]{8,10}$/'],
            'email_parent' => 'required|email|max:100',

            'bac_type' => 'required|in:Officiel,Libre',
            'matricule' => 'nullable|string|size:9',
            'num_table' => 'nullable|string|max:50',
            'etablissement_origine' => 'nullable|string|max:150',
            'centre_composition' => 'required|string|max:100',
            'moyenne_gen' => ['nullable', 'regex:/^\d{1,2}([,.]\d{1,2})?$/'],
            'session' => 'required|digits:4',
            'serie_bac' => 'required|string|max:50',
            'mention_bac' => 'required|string|max:50',
            'total_points' => 'nullable|integer|min:0|max:999',

            'moy_class_fr' => ['nullable', 'regex:/^\d{1,2}([,.]\d{1,2})?$/'],
            'moy_class_en' => ['nullable', 'regex:/^\d{1,2}([,.]\d{1,2})?$/'],
            'moy_class_maths' => ['nullable', 'regex:/^\d{1,2}([,.]\d{1,2})?$/'],
            'note_bac_fr' => 'required|numeric|between:0,20',
            'note_bac_en' => 'required|numeric|between:0,20',
            'note_bac_maths' => 'required|numeric|between:0,20',

            'specialites' => 'required|array|size:5',
            'specialites.*' => 'string|max:100',

            'sources' => 'required|array|min:1',
            'sources.*' => 'string|max:100',
            'releve_bac' => 'nullable|file|mimes:pdf,jpg|max:3072', // 3 Mo = 3072 Ko
            'photo_candidat' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            // autres champs...
        ];
    }

    public function withValidator($validator)
    {
        // Autre nationalité
        $validator->sometimes('autre_nationalite', 'required|string|max:50', function ($input) {
            return $input->nationalite === 'Autre';
        });
        // Candidat officiel
        if ($this->input('bac_type') === 'Officiel') {
            $validator->addRules([
                'matricule' => 'required|string|size:9',
                'moyenne_gen' => ['nullable', 'regex:/^\d{1,2}([,.]\d{1,2})?$/'],
                'moy_class_fr' => ['required', 'regex:/^\d{1,2}([,.]\d{1,2})?$/'],
                'moy_class_en' => ['required', 'regex:/^\d{1,2}([,.]\d{1,2})?$/'],
                'moy_class_maths' => ['required', 'regex:/^\d{1,2}([,.]\d{1,2})?$/'],
                'etablissement_origine' => 'required|string',
            ]);

            // Candidat libre
            if ($this->input('bac_type') === 'Libre') {
                $validator->addRules([
                    'num_table' => 'required|string|max:20',
                ]);
            }

            //Series
            if ($this->input('nationalite') === 'Côte d\'Ivoire' || $this->input('nationalite') === 'RCI' || $this->input('nationalite') === 'ivoirienne') {
                $validator->addRules([
                    'serie_bac' => 'required|in:A1,A2,B,C,D,E,F,G1,G2,BT',
                ]);
            } else {
                $validator->addRules([
                    'serie_bac' => 'required|in:Littéraire,Scientifique,Tertiaire',
                ]);
            }
        }
    }


    public function messages(): array
    {
        return [
            'nom.required' => 'Le nom du candidat est obligatoire.',
            'prenoms.required' => 'Les prénoms sont obligatoires.',
            'date_naissance.required' => 'La date de naissance est obligatoire.',
            'date_naissance.date' => 'La date de naissance doit être une date comprise entre 2002-01-01 et 2012-12-31.',
            'lieu_naissance.required' => 'Le lieu de naissance est obligatoire.',
            'sexe' => 'Le sexe doit être "Masculin" ou "Féminin".',
            'nationalite.required' => 'La nationalité est obligatoire.',
            'autre_nationalite.required' => 'Veuillez préciser votre nationalité si vous avez sélectionné "Autre Nationalite".',
            'phone_candidat.regex' => 'Le numéro du candidat doit commencer par +225 ou 00225 et contenir 8 à 10 chiffres.',
            'email_candidat.email' => 'L’adresse email du candidat doit être valide.',
            'nom_parent.required' => 'Le nom du tuteur est obligatoire.',
            'phone_parent.regex' => 'Le numéro du tuteur doit commencer par +225 ou 00225 et contenir 8 à 10 chiffres.',
            'email_parent.email' => 'L’adresse email du tuteur doit être valide.',
            'bac_type.in' => 'Le type de candidat doit être "Officiel" ou "Libre".',
            'centre_composition.required' => 'Le centre de composition est obligatoire.',
            'moyenne_gen.regex' => 'La moyenne générale doit être un entier ou un décimal avec deux chiffres après la virgule. Exemple : 12 ou 12,30.',
            'session.digits' => 'La session doit être une année à 4 chiffres.',
            'total_points.max' => 'Le total de points ne doit pas dépasser 999.',
            'moy_class_fr.regex' => 'La moyenne de classe en français doit être un entier ou un décimal avec deux chiffres après la virgule. Exemple : 12 ou 12,30.',
            'moy_class_en.regex' => 'La moyenne de classe en anglais doit être un entier ou un décimal avec deux chiffres après la virgule. Exemple : 12 ou 12,30.',
            'moy_class_maths.regex' => 'La moyenne de classe en maths doit être un entier ou un décimal avec deux chiffres après la virgule. Exemple : 12 ou 12,30.',
            'note_bac_fr.between' => 'La note au bac en français doit être entre 0 et 20.',
            'note_bac_en.between' => 'La note au bac en anglais doit être entre 0 et 20.',
            'note_bac_maths.between' => 'La note au bac en maths doit être entre 0 et 20.',
            'specialites.required' => 'Veuillez sélectionner 5 spécialités.',
            'specialites.size' => 'Vous devez sélectionner exactement 5 spécialités.',
            'sources.required' => 'Veuillez indiquer comment vous avez connu le concours.',
            'sources.min' => 'Veuillez cocher au moins une source d’information.',

            //required
            'matricule.required' => 'Le matricule est obligatoire pour les candidats officiels.',
            'moyenne_gen.required' => 'La moyenne générale est obligatoire pour les candidats officiels.',
            'moy_class_fr.required' => 'La moyenne de classe en français est obligatoire pour les candidats officiels.',
            'moy_class_en.required' => 'La moyenne de classe en anglais est obligatoire pour les candidats officiels.',
            'moy_class_maths.required' => 'La moyenne de classe en maths est obligatoire pour les candidats officiels.',
            'num_table.required' => 'Le numéro de table est requis pour les candidats libres.',
            'etablissement_origine.required' => 'L’établissement d’origine est obligatoire pour les candidats officiels.',
            //photo
            'photo_candidat.required' => 'Veuillez télécharger une image.',
            'photo_candidat.image' => 'Le fichier doit être une image.',
            'photo_candidat.mimes' => 'L’image doit être un fichier de type : jpeg, png, jpg.',
            'photo_candidat.max' => 'L’image ne doit pas dépasser 2048 kilo-octets.',
            'photo_candidat.dimensions' => 'La largeur minimale de l’image doit être de 100 pixels.',

            //relévé

            'releve_bac.required' => 'Veuillez joindre le relevé de notes du BAC.',
            'releve_bac.image' => 'Le fichier doit être un document.',
            'releve_bac.mimes' => 'Le document doit être au format PDF ou JPG.',
            'releve_bac.max' => 'Le document ne doit pas dépasser 3 Mo.',
        ];
    }
}
