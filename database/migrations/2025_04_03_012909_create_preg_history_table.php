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
        Schema::create('pregHistory', function (Blueprint $table) {
            $table->id('pregID');
            $table->uuid('pID');
            $table->integer('G')->nullable(); // Gravida
            $table->integer('P')->nullable(); // Para
            $table->integer('Term')->nullable();
            $table->boolean('Preterm')->default(false);
            $table->boolean('Abortion')->default(false);
            $table->boolean('Living')->default(false);
            $table->date('dateof_abortion')->nullable();
            $table->date('dateof_last_delivery')->nullable();
            $table->date('LMP')->nullable(); // Last Menstrual Period
            $table->date('EDC')->nullable(); // Estimated Date of Delivery
            $table->string('familyplanningmethod')->nullable();
            $table->text('remarks')->nullable();
            
            $table->foreign('pID')->references('pID')->on('patients')->onDelete('cascade');
            
            $table->timestamps(); // Adds created_at and updated_at columns
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pregHistory');
    }
};