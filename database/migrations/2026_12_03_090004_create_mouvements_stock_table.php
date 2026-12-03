<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mouvements_stock', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->foreignId('produit_id')->constrained('produits');
            $table->foreignId('user_id')->nullable()->constrained('users');
            $table->string('type');
            $table->decimal('quantite', 12, 3);
            $table->decimal('quantite_avant', 12, 3);
            $table->decimal('quantite_apres', 12, 3);
            $table->string('origine');
            $table->foreignId('activite_id')->nullable()->constrained('activites');
            $table->foreignId('campagne_id')->nullable()->constrained('campagnes');
            // Les clés étrangères vers les récoltes et les ventes seront ajoutées avec leurs tables.
            $table->unsignedBigInteger('recolte_id')->nullable();
            $table->unsignedBigInteger('vente_id')->nullable();
            $table->string('motif')->nullable();
            $table->dateTime('date_mouvement');
            $table->timestamps();

            $table->index(['exploitation_id', 'date_mouvement']);
            $table->index(['produit_id', 'date_mouvement']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mouvements_stock');
    }
};
