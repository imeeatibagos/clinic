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
            $table->unsignedSmallInteger('systolic')->nullable()->comment('Upper BP number (mmHg)');
            $table->unsignedSmallInteger('diastolic')->nullable()->comment('Lower BP number (mmHg)');
        });
    
        // Process records in batches with explicit ordering
        DB::table('prenatal_record')
            ->orderBy('prenatalID')  // Add orderBy clause
            ->whereNotNull('blood_pressure')
            ->chunk(200, function ($surveys) {
                foreach ($surveys as $survey) {
                    $bpParts = explode('/', $survey->blood_pressure);
                    if (count($bpParts) === 2) {
                        DB::table('prenatal_record')
                            ->where('prenatalID', $survey->prenatalID)
                            ->update([
                                'systolic' => (int)trim($bpParts[0]),
                                'diastolic' => (int)trim($bpParts[1])
                            ]);
                    }
                }
            });
    
        Schema::table('prenatal_record', function (Blueprint $table) {
            $table->dropColumn('blood_pressure');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('prenatal_record', function (Blueprint $table) {
            $table->string('blood_pressure', 10)->nullable();
        });
    
        DB::table('prenatal_record')
            ->orderBy('prenatalID')  // Add orderBy here too
            ->whereNotNull('systolic')
            ->chunk(200, function ($surveys) {
                foreach ($surveys as $survey) {
                    DB::table('prenatal_record')
                        ->where('prenatalID', $survey->prenatalID)
                        ->update([
                            'blood_pressure' => $survey->systolic . '/' . $survey->diastolic
                        ]);
                }
            });
    
        Schema::table('prenatal_record', function (Blueprint $table) {
            $table->dropColumn(['systolic', 'diastolic']);
        });
    }
};
