<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('health_surveys', function (Blueprint $table) {
            // Check and drop columns if they exist
            if (Schema::hasColumn('health_surveys', 'systolic')) {
                $table->dropColumn('systolic');
            }
            if (Schema::hasColumn('health_surveys', 'diastolic')) {
                $table->dropColumn('diastolic');
            }
        });
    }
    
    public function down()
    {
        Schema::table('health_surveys', function (Blueprint $table) {
            // Recreate the columns if needed (for rollback)
            if (!Schema::hasColumn('health_surveys', 'systolic')) {
                $table->unsignedSmallInteger('systolic')->nullable()->comment('Upper BP number (mmHg)');
            }
            if (!Schema::hasColumn('health_surveys', 'diastolic')) {
                $table->unsignedSmallInteger('diastolic')->nullable()->comment('Lower BP number (mmHg)');
            }
        });
    }
};