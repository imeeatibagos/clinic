<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id('pID');
            $table->string('firstname');
            $table->string('middlename')->nullable();
            $table->string('lastname');
            $table->string('suffix')->nullable();
            $table->enum('sex', ['male', 'female']);
            $table->date('birthdate');
            $table->string('placeofbirth');
            $table->enum('civilstatus', ['Single', 'Married', 'Divorced']);
            $table->string('contactNumber');
            $table->text('address');
            $table->string('educational_attainment');
            $table->string('employment_status');
            $table->string('occupation');
            $table->enum('PHIC_membership', ['NHTS', 'LGU', '4Ps']);
            $table->enum('Family_Position', ['Father', 'Mother', 'Son', 'Daughter', 'Others']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};
