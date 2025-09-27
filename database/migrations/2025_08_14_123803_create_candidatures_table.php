<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('candidatures', function (Blueprint $table) {
            $table->id();
            // Identité
            $table->string('numero_candidat')->nullable();
            $table->string('nom')->nullable();
            $table->string('prenoms')->nullable();
            $table->year('annee_naissance')->nullable();
            $table->date('date_naissance')->nullable();
            $table->string('lieu_naissance')->nullable();
            $table->string('sexe')->nullable();
            $table->string('nationalite')->nullable();
            $table->string('autre_nationalite')->nullable();
            $table->string('phone_candidat')->nullable();
            $table->string('email_candidat')->nullable();

            // Tuteur
            $table->string('nom_parent')->nullable();
            $table->string('phone_parent')->nullable();
            $table->string('email_parent')->nullable();

            // Cursus
            $table->string('bac_type')->nullable();
            $table->string('matricule')->nullable(); // conditionnel si bac libre
            $table->string('num_table')->nullable();
            $table->string('etablissement_origine')->nullable();
            $table->string('centre_composition')->nullable();
            $table->decimal('moyenne_gen', 5, 2)->nullable();
            $table->year('session');
            $table->string('serie_bac');
            $table->string('mention_bac');
            $table->integer('total_points')->nullable();

            // Moyennes et notes
            $table->decimal('moy_class_fr', 5, 2)->nullable();
            $table->decimal('moy_class_en', 5, 2)->nullable();
            $table->decimal('moy_class_maths', 5, 2)->nullable();
            $table->decimal('note_bac_fr', 5, 2);
            $table->decimal('note_bac_en', 5, 2);
            $table->decimal('note_bac_maths', 5, 2);

            // Spécialités
            $table->json('specialites')->nullable(); // array of 5 ordered choices

            // Sources d'information
            $table->json('sources')->nullable(); // array of selected channels

            // Fichiers
            $table->string('photo_candidat')->nullable();
            $table->string('releve_bac')->nullable();
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('candidatures');
    }
};
