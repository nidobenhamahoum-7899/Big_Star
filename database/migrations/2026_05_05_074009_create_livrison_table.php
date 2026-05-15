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
        Schema::create('livrisions', function (Blueprint $table) {
            $table->id();
            $table->string('nom_entrprise');
            $table->string('wilaya');
            $table->integer('tarif')->nullable();
            $table->integer('stop_desk')->nullable();
            $table->integer('annule')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('livrisions');
    }
};
