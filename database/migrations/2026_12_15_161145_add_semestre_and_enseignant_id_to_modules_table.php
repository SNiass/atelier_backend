<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;



  

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('modules', function (Blueprint $table) {
            $table->string('semestre', 2)->nullable();

            $table->foreignId('enseignant_id')
                ->nullable()
                ->constrained('enseignants')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('modules', function (Blueprint $table) {
            $table->dropForeign(['enseignant_id']);
            $table->dropColumn(['enseignant_id', 'semestre']);
        });
    }
};