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
        Schema::table('patients', function (Blueprint $table) {
            $table->string('added_by_role')->default('NURSE')
                  ->comment('Role of user who added this patient (NURSE or BHW)');
            
            $table->foreignId('added_by_id')
                  ->constrained('users')
                  ->comment('ID of user who added this patient');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('patients', function (Blueprint $table) {
            // Drop foreign key first
            $table->dropForeign(['added_by_id']);
            
            // Then drop the columns
            $table->dropColumn(['added_by_role', 'added_by_id']);
        });
    }
};