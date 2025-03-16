<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableSpouse extends Migration
{
    public function up()
    {
        Schema::create('spouse', function (Blueprint $table) {
            $table->id('sID');
            $table->char('pID', 36);  // Changed to CHAR(36) to store UUID
            $table->string('firstname');
            $table->string('middlename')->nullable();
            $table->string('lastname');
            $table->string('suffix')->nullable();
            $table->integer('age')->nullable();
            $table->date('birthdate');
            $table->string('occupation')->nullable();
            
            // Foreign key constraint with onDelete cascading
            $table->foreign('pID')->references('pID')->on('patients')->onDelete('cascade');
            
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('spouse');
    }
}
