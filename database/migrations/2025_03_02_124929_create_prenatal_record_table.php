<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePrenatalRecordTable extends Migration
{
    public function up()
    {
        Schema::create('prenatal_record', function (Blueprint $table) {
            $table->id('prenatalID'); 
            $table->char('pID', 36); 
            $table->foreign('pID')->references('pID')->on('patients')->onDelete('cascade'); 
            $table->date('visit_date');
            $table->decimal('weight', 5, 2)->comment('Weight in kilograms');
            $table->decimal('height', 5, 2)->comment('Height in centimeters');
            $table->integer('age_of_gestation')->comment('Age of gestation in weeks');
            $table->string('blood_pressure', 10)->comment('Format: Systolic/Diastolic (e.g., 120/80)');
            $table->enum('nutritional_status', ['Normal', 'Underweight', 'Overweight']);
            $table->text('birth_plan')->nullable();
            $table->text('dental_examination')->nullable();
            $table->date('laboratory_tests_date')->nullable();
            $table->decimal('hemoglobin_count', 5, 2)->comment('Hemoglobin count in g/dL')->nullable();
            $table->text('urinalysis')->nullable();
            $table->text('complete_blood_count')->nullable();
            $table->enum('sti_syndromic_approach', ['Syphilis', 'HIV', 'Hepatitis B'])->nullable();
            $table->text('stool_examination')->nullable();
            $table->text('acetic_acid_wash')->nullable();
            $table->date('tetanus_vaccine_date')->nullable();
            $table->enum('treatments', ['Syphilis', 'Antiretroviral', 'Bacteriuria', 'Anemia'])->nullable();
            $table->date('date_returned')->nullable();
            $table->string('health_service_provider', 100)->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('prenatal_record');
    }
}