<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('prenatal_records', function (Blueprint $table) {
            $table->after('remarks', function (Blueprint $table) {
                $table->json('risk_assessment')->nullable()->comment('AI-generated risk assessment in JSON format');
                $table->json('ai_recommendations')->nullable()->comment('AI-generated clinical recommendations');
                $table->string('urgency_level', 10)->nullable()->comment('low/medium/high');
                $table->string('blood_pressure', 10)->nullable()->comment('Formatted as "systolic/diastolic"');
            });
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('prenatal_records', function (Blueprint $table) {
            $table->dropColumn([
                'risk_assessment',
                'ai_recommendations',
                'urgency_level',
                'blood_pressure'
            ]);
        });
    }
};