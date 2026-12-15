<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deliberations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('etudiant_id')
                ->constrained('etudiants')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->enum('decision', ['admis', 'ajourne']);

            $table->text('appreciation')->nullable();

            $table->date('date_deliberation');

            $table->timestamps();

            $table->unique('etudiant_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deliberations');
    }
};
