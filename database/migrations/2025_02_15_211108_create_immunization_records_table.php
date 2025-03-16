<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('immunization_records', function (Blueprint $table) {
            $table->id();
            $table->uuid('pID'); 
            $table->string('motherName');
            $table->string('fatherName');
            $table->decimal('birthWeight', 5, 2);
            $table->decimal('birthHeight', 5, 2);
            $table->integer('doses')->default(0);
            $table->text('remarks')->nullable(); 
            $table->timestamps();

            $table->foreign('pID')->references('pID')->on('patients')->onDelete('cascade');
        });
    }

    public function down() {
        Schema::dropIfExists('immunization_records');
    }
};

