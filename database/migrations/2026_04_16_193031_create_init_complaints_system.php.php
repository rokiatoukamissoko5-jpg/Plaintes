<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // On crée d'abord les dossiers car les plaintes en dépendent
        Schema::create('folders', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        // On crée la table complaints AVEC toutes ses colonnes
        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->string('plaintiff_name')->nullable();
            $table->string('location')->nullable();
            $table->dateTime('incident_date')->nullable();
            $table->string('priority')->default('normal');
            $table->string('status')->default('en_attente');
            
            // Liaison directe avec la table folders
            $table->foreignId('folder_id')->nullable()->constrained('folders')->onDelete('set null');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('complaints');
        Schema::dropIfExists('folders');
    }
};