<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('operations_financieres', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->string('type');
            $table->string('categorie');
            $table->string('libelle');
            $table->decimal('montant', 14, 2);
            $table->date('date_operation');
            $table->foreignId('campagne_id')->nullable()->constrained('campagnes');
            $table->foreignId('activite_id')->nullable()->constrained('activites');
            // La clé étrangère vers les ventes sera ajoutée avec la table ventes.
            $table->unsignedBigInteger('vente_id')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users');
            $table->timestamps();

            $table->index(['exploitation_id', 'date_operation']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('operations_financieres');
    }
};
