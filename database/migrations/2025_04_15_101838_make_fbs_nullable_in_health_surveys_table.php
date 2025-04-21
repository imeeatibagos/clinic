<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class MakeFBSNullableInHealthSurveysTable extends Migration
{
    public function up()
    {
        Schema::table('health_surveys', function (Blueprint $table) {
            $table->decimal('FBS', 8, 2)->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('health_surveys', function (Blueprint $table) {
            $table->decimal('FBS', 8, 2)->nullable(false)->change();
        });
    }
}
