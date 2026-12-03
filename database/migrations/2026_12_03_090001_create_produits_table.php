<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->string('code');
            $table->string('nom');
            $table->string('categorie');
            $table->string('unite');
            $table->decimal('seuil_minimum', 12, 3)->default(0);
            $table->decimal('quantite_disponible', 12, 3)->default(0);
            $table->decimal('prix_reference', 12, 2)->nullable();
            $table->boolean('actif')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['exploitation_id', 'code']);
        });

        // Dernier filet de sécurité : le stock ne peut jamais être négatif (MySQL/MariaDB/PostgreSQL).
        // SQLite ne permet pas d'ajouter une contrainte CHECK après coup : seul le StockService protège alors.
        if (DB::getDriverName() !== 'sqlite') {
            DB::statement('ALTER TABLE produits ADD CONSTRAINT produits_quantite_positive CHECK (quantite_disponible >= 0)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('produits');
    }
};
