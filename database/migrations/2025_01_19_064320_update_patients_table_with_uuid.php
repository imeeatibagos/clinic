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
            // Add 'pID' column as UUID and set it as the primary key
            $table->uuid('pID')->primary()->first();
        });

        // Update existing rows with unique UUIDs
        DB::table('patients')->get()->each(function ($patient) {
            DB::table('patients')
                ->whereNull('pID') // Ensure we only update rows with null pID
                ->update(['pID' => (string) Str::uuid()]);
        });
    }

    public function down(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            // Drop the UUID 'pID' column
            $table->dropColumn('pID');
        });

        Schema::table('patients', function (Blueprint $table) {
            // Add back the 'pID' column as auto-increment integer and set as primary key
            $table->id('pID')->first();
        });
    }
};
