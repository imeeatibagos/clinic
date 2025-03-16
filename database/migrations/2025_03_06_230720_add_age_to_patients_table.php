<?php

// database/migrations/xxxx_xx_xx_add_age_to_patients_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAgeToPatientsTable extends Migration
{
    public function up()
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->integer('age')->nullable()->after('birthdate'); // Add the "age" column
        });
    }

    public function down()
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->dropColumn('age'); // Remove the "age" column if the migration is rolled back
        });
    }
}