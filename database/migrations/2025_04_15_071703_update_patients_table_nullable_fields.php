<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            // Make these fields nullable
            $table->string('contactNumber')->nullable()->change();
            $table->string('educational_attainment')->nullable()->change();
            $table->string('employment_status')->nullable()->change();
            $table->string('occupation')->nullable()->change();
            $table->enum('PHIC_membership', ['NHTS', 'LGU', '4Ps'])->nullable()->change();
            $table->enum('Family_Position', ['Father', 'Mother', 'Son', 'Daughter', 'Others'])->nullable()->change();
            
            // Add 'Live-in' to civilstatus enum
            $table->enum('civilstatus', ['Single', 'Married', 'Divorced', 'Live-in'])->change();
        });
    }

    public function down(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            // Revert nullable fields
            $table->string('contactNumber')->nullable(false)->change();
            $table->string('educational_attainment')->nullable(false)->change();
            $table->string('employment_status')->nullable(false)->change();
            $table->string('occupation')->nullable(false)->change();
            $table->enum('PHIC_membership', ['NHTS', 'LGU', '4Ps'])->nullable(false)->change();
            $table->enum('Family_Position', ['Father', 'Mother', 'Son', 'Daughter', 'Others'])->nullable(false)->change();
            
            // Revert civilstatus enum
            $table->enum('civilstatus', ['Single', 'Married', 'Divorced'])->change();
        });
    }
};