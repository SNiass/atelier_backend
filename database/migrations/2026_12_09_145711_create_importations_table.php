
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('importations', function (Blueprint $table) {
            $table->id();

            $table->string('departement');
            $table->string('filiere');
            $table->string('semestre');
            $table->string('module');
            $table->date('date_examen');

            $table->string('fichier');
            $table->string('nom_original');

            $table->boolean('appliquer_tous')->default(false);
            $table->string('statut')->default('En attente');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('importations');
    }
};
