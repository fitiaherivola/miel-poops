<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('campagnes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->foreignId('rucher_id')->constrained('ruchers');
            $table->string('code');
            $table->string('nom');
            $table->string('type_production');
            $table->date('date_debut');
            $table->date('date_fin_prevue');
            $table->date('date_fin_reelle')->nullable();
            $table->string('statut')->default('prevue');
            $table->text('observations')->nullable();
            $table->timestamps();

            $table->unique(['exploitation_id', 'code']);
            $table->index(['rucher_id', 'type_production', 'statut']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campagnes');
    }
};
