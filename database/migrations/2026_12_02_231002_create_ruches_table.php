<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ruches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exploitation_id')->constrained('exploitations')->cascadeOnDelete();
            $table->foreignId('rucher_id')->constrained('ruchers');
            $table->string('code');
            $table->string('nom')->nullable();
            $table->string('type')->default('langstroth');
            $table->date('date_installation')->nullable();
            $table->string('etat_general')->nullable();
            $table->string('statut')->default('active');
            $table->text('observations')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['exploitation_id', 'code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ruches');
    }
};
