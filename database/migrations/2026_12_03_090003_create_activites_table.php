<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->foreignId('campagne_id')->nullable()->constrained('campagnes');
            $table->foreignId('rucher_id')->nullable()->constrained('ruchers');
            $table->foreignId('ruche_id')->nullable()->constrained('ruches');
            $table->foreignId('colonie_id')->nullable()->constrained('colonies');
            $table->foreignId('user_id')->constrained('users');
            $table->string('type');
            $table->date('date_activite');
            $table->text('description')->nullable();
            $table->string('etat_constate')->nullable();
            $table->decimal('cout', 12, 2)->nullable();
            $table->timestamps();

            $table->index(['exploitation_id', 'date_activite']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activites');
    }
};
