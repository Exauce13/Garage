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
        Schema::create('voitures', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('user_email')->nullable();
            $table->foreign('user_email')->references('email')->on('users');
            $table->string('marque');
            $table->year('annee');
            $table->string('immatriculation')->unique();
            $table->string('modele');
            $table->json('services');
            $table->string('reparation')->default('En cours de réparation');
            $table->timestamps();
    
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('voitures');
    }
};
