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
            // Check if foreign key exists before dropping
            if (Schema::hasColumn('patients', 'added_by_id')) {
                // Drop foreign key constraint first
                
                
                // Then drop the columns
                $table->dropColumn('added_by_id');
            }
            
            // Drop the role column if it exists
            if (Schema::hasColumn('patients', 'added_by_role')) {
                $table->dropColumn('added_by_role');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('patients', function (Blueprint $table) {
            // Recreate the columns
            $table->string('added_by_role')->default('NURSE');
            $table->unsignedBigInteger('added_by_id');
            
            // Re-add the foreign key constraint
            $table->foreign('added_by_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');
        });
    }
};