<?php

// database/migrations/xxxx_xx_xx_create_health_surveys_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHealthSurveysTable extends Migration
{
    public function up()
    {
        Schema::create('health_surveys', function (Blueprint $table) {
            $table->id('hsID'); // Primary key (auto-incrementing integer)
            $table->uuid('pID'); // Foreign key to patients table (UUID)
            $table->string('BP', 10)->comment('Blood Pressure (e.g., 120/80)');
            $table->decimal('WT', 5, 2)->comment('Weight in kilograms');
            $table->decimal('HT', 5, 2)->comment('Height in centimeters');
            $table->decimal('BMI', 5, 2)->comment('Body Mass Index');
            $table->decimal('WAIST', 5, 2)->comment('Waist circumference in centimeters');
            $table->string('RR', 10)->comment('Respiratory Rate (e.g., 16/min)');
            $table->decimal('TEMP', 4, 2)->comment('Temperature in Celsius');
            $table->decimal('FBS', 5, 2)->comment('Fasting Blood Sugar in mg/dL');
            $table->date('survey_date')->comment('Date of the health survey');
            $table->timestamps(); // created_at and updated_at timestamps

            // Foreign key constraint
            $table->foreign('pID')->references('pID')->on('patients')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('health_surveys');
    }
}