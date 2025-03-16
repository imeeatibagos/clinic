<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            // Drop the existing 'pID' column
            $table->dropColumn('pID');
        });

        Schema::table('patients', function (Blueprint $table) {
            // Add the 'pID' column as UUID and set it as primary key
            $table->uuid('pID')->primary()->first();
        });

        // Generate and update UUIDs for existing rows
        DB::table('patients')->get()->each(function ($patient) {
            DB::table('patients')
                ->where('id', $patient->id) // Reference the existing primary key if available
                ->update(['pID' => (string) Str::uuid()]);
        });
    }

    public function down(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            // Drop the 'pID' column
            $table->dropColumn('pID');
        });

        Schema::table('patients', function (Blueprint $table) {
            // Add back 'pID' as an auto-increment primary key
            $table->id('pID')->first();
        });
    }
};
