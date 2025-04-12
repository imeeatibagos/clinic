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
            
            // For UUID foreign key
            $table->uuid('added_by_id')
                  ->nullable()
                  ->comment('ID of user who added this patient');
            
            // Add the foreign key constraint
            $table->foreign('added_by_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('set null'); // or 'cascade' as needed
        });
    }
    
    public function down()
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->dropForeign(['added_by_id']);
            $table->dropColumn(['added_by_role', 'added_by_id']);
        });
    }
};
