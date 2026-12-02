<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('colonies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->foreignId('ruche_id')->constrained('ruches');
            $table->string('identifiant');
            $table->date('date_installation');
            $table->string('etat')->default('moyenne');
            $table->unsignedTinyInteger('niveau_developpement')->nullable();
            $table->unsignedSmallInteger('reine_annee')->nullable();
            $table->string('reine_origine')->nullable();
            $table->string('statut')->default('active');
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['exploitation_id', 'identifiant']);
            $table->index(['ruche_id', 'statut']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('colonies');
    }
};
