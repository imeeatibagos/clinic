<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Check if 'id' column exists before altering
            if (Schema::hasColumn('users', 'id')) {
                // Change the 'id' column to UUID and set default
                $table->uuid('id')->default(Str::uuid())->change();
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Optionally, revert the 'id' column to auto-increment integer
            $table->bigIncrements('id')->change();
        });
    }
};
