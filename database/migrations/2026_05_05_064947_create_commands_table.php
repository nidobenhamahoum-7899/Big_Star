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
        Schema::create('commands', function (Blueprint $table) {
            $table->id();
            $table->integer('etat');
            $table->integer('Qte');
            $table->boolean('toggale')->default(false); 
            $table->integer('etat_de_livraison')->default(0);
            $table->string('type_de_livraison')->nullable();
            $table->foreignId('user_id')->constrained();
            
            $table->foreignId('produit_id')->constrained('produits')->onDelete('cascade');
            $table->timestamps();
            $table->index(['user_id', 'etat']);
            $table->index(['produit_id']);
            $table->index(['etat_de_livraison']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commands');
    }
};
