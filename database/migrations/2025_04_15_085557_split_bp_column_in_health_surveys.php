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
        Schema::table('health_surveys', function (Blueprint $table) {
            $table->unsignedSmallInteger('systolic')->nullable()->comment('Upper BP number (mmHg)');
            $table->unsignedSmallInteger('diastolic')->nullable()->comment('Lower BP number (mmHg)');
        });
    
        // Process records in batches with explicit ordering
        DB::table('health_surveys')
            ->orderBy('hsID')  // Add orderBy clause
            ->whereNotNull('BP')
            ->chunk(200, function ($surveys) {
                foreach ($surveys as $survey) {
                    $bpParts = explode('/', $survey->BP);
                    if (count($bpParts) === 2) {
                        DB::table('health_surveys')
                            ->where('hsID', $survey->hsID)
                            ->update([
                                'systolic' => (int)trim($bpParts[0]),
                                'diastolic' => (int)trim($bpParts[1])
                            ]);
                    }
                }
            });
    
        Schema::table('health_surveys', function (Blueprint $table) {
            $table->dropColumn('BP');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('health_surveys', function (Blueprint $table) {
            $table->string('BP', 10)->nullable();
        });
    
        DB::table('health_surveys')
            ->orderBy('hsID')  // Add orderBy here too
            ->whereNotNull('systolic')
            ->chunk(200, function ($surveys) {
                foreach ($surveys as $survey) {
                    DB::table('health_surveys')
                        ->where('hsID', $survey->hsID)
                        ->update([
                            'BP' => $survey->systolic . '/' . $survey->diastolic
                        ]);
                }
            });
    
        Schema::table('health_surveys', function (Blueprint $table) {
            $table->dropColumn(['systolic', 'diastolic']);
        });
    }
};
