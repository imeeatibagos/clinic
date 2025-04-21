<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('prenatal_record', function (Blueprint $table) {
            // Check and drop columns if they exist
            if (Schema::hasColumn('prenatal_record', 'systolic')) {
                $table->dropColumn('systolic');
            }
            if (Schema::hasColumn('prenatal_record', 'diastolic')) {
                $table->dropColumn('diastolic');
            }
        });
    }
    
    public function down()
    {
        Schema::table('prenatal_record', function (Blueprint $table) {
            // Recreate the columns if needed (for rollback)
            if (!Schema::hasColumn('prenatal_record', 'systolic')) {
                $table->unsignedSmallInteger('systolic')->nullable()->comment('Upper BP number (mmHg)');
            }
            if (!Schema::hasColumn('prenatal_record', 'diastolic')) {
                $table->unsignedSmallInteger('diastolic')->nullable()->comment('Lower BP number (mmHg)');
            }
        });
    }
};