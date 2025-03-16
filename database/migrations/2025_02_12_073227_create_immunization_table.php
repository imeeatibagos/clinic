<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        // Create vaccines table
        Schema::create('immunization', function (Blueprint $table) {
            $table->id('vacID'); // Auto-incrementing primary key
            $table->string('vacName'); // Vaccine name
            $table->enum('patientCategory', ['Infant', 'Adolescent', 'Women']); // Category
            $table->timestamps();
        });

        // Create patient_vaccines table (relationship between patient and vaccine)
        Schema::create('patient_vaccines', function (Blueprint $table) {
            $table->id('pvID'); // Auto-incrementing primary key
            $table->uuid('pID'); // Foreign key for patient (UUID)
            $table->unsignedBigInteger('vacID'); // Foreign key for vaccine
            $table->date('dateGiven')->nullable(); // Date vaccine was given
            $table->boolean('given')->default(false); // Whether the vaccine was administered
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('pID')->references('pID')->on('patients')->onDelete('cascade');
            $table->foreign('vacID')->references('vacID')->on('immunization')->onDelete('cascade');
        });
    }

    public function down() {
        Schema::dropIfExists('patient_vaccines');
        Schema::dropIfExists('immunization');
    }
};
