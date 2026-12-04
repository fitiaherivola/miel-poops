<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recoltes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->foreignId('campagne_id')->constrained('campagnes');
            $table->foreignId('produit_id')->constrained('produits');
            $table->foreignId('user_id')->constrained('users');
            $table->date('date_recolte');
            $table->decimal('quantite', 12, 3);
            $table->text('observations')->nullable();
            $table->timestamps();

            $table->index(['exploitation_id', 'date_recolte']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recoltes');
    }
};
