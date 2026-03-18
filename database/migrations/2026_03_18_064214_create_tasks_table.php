<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('activitati', function (Blueprint $table) {
            $table->id(); // ID unic
            $table->string('nume'); // Nume activitate
            $table->text('descriere'); // Descriere activitate
            $table->enum('stare', ['În curs', 'Finalizată', 'Anulată']); // Stare activitate
            $table->timestamp('data_modificarii')->nullable(); // Data modificării
            $table->timestamps(); // Data creării (created_at)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activitati');
    }
};
