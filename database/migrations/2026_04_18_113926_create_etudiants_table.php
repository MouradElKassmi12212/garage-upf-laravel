<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
{
    Schema::create('etudiants', function (Blueprint $table) {
        $table->id();
        $table->string('cne')->unique();    // Code National
        $table->string('cin')->unique();    // Carte d'Identité Nationale (Ajouté)
        $table->string('nom');
        $table->string('prenom');
        $table->string('email')->unique();  // Email universitaire (Ajouté)
        $table->string('filiere');          // Ex: Génie Informatique
        $table->integer('annee');           // Ex: 2
        $table->string('telephone')->nullable(); // (Ajouté)
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('etudiants');
    }
};
