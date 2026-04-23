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
        Schema::create('facturemail', function (Blueprint $table) {
            $table->id();
            $table->integer('numero_facture');
            $table->string('type_véhicule');
            $table->string('immatriculation')->nullable()->unique();
            $table->string('reparations');
            $table->integer('montant_totale');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('facturemail');
    }
};
