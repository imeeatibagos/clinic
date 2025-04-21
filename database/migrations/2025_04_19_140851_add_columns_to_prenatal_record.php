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
        Schema::table('prenatal_record', function (Blueprint $table) {
            $table->after('blood_pressure', function (Blueprint $table) {
                $table->text('clinical_insights')->nullable();
                $table->json('key_findings')->nullable();
            });
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('prenatal_record', function (Blueprint $table) {
            $table->dropColumn([
                'clinical_insights',
                'key_findings'
            ]);
        });
    }
};