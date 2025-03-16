<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHistoryOfPatientsTable extends Migration
{
    public function up()
    {
        Schema::create('patient_history', function (Blueprint $table) {
            $table->id('patient_history_ID');
            $table->uuid('pID');
          

            // Medical History Fields
            $table->boolean('HPN')->default(false);
            $table->boolean('DM')->default(false);
            $table->enum('pastIllnesses', ['Thyroid', 'Cardiac', 'TB', 'Asthma'])->nullable();
            $table->boolean('previous_hospitalization')->default(false);
            $table->boolean('previous_surgeries')->default(false);
            $table->string('known_allergies')->nullable();

            // Personal History Fields
            $table->boolean('personal_smoking')->nullable();
            $table->integer('personal_stickperday')->nullable();
            $table->boolean('personal_drinking')->nullable();
            $table->integer('personal_bottleperday')->nullable();
            $table->boolean('personal_substanceAbuse')->nullable();

            // Family History Fields
            $table->boolean('fam_HPN')->default(false);
            $table->boolean('fam_DM')->default(false);
            $table->boolean('fam_Cardiac_Dse')->default(false);
            $table->string('fam_Others')->nullable();

            // Timestamps
            $table->timestamps();

            $table->foreign('pID')->references('pID')->on('patients')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('patient_history');
    }
}
