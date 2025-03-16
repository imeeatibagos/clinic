<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VaccineSeeder extends Seeder {
    public function run() {
        $vaccines = [
            ['vacName' => 'BCG', 'patientCategory' => 'Infant'],
            ['vacName' => 'HepaB', 'patientCategory' => 'Infant'],
            ['vacName' => 'Penta1', 'patientCategory' => 'Infant'],
            ['vacName' => 'Penta2', 'patientCategory' => 'Infant'],
            ['vacName' => 'Penta3', 'patientCategory' => 'Infant'],
            ['vacName' => 'OPV1', 'patientCategory' => 'Infant'],
            ['vacName' => 'OPV2', 'patientCategory' => 'Infant'],
            ['vacName' => 'OPV3', 'patientCategory' => 'Infant'],
            ['vacName' => 'PVC1', 'patientCategory' => 'Infant'],
            ['vacName' => 'PVC2', 'patientCategory' => 'Infant'],
            ['vacName' => 'PVC3', 'patientCategory' => 'Infant'],
            ['vacName' => 'IPV', 'patientCategory' => 'Infant'],
            ['vacName' => 'Rota1', 'patientCategory' => 'Infant'],
            ['vacName' => 'Rota2', 'patientCategory' => 'Infant'],
            ['vacName' => 'MMRI1', 'patientCategory' => 'Infant'],
            ['vacName' => 'MMRI2', 'patientCategory' => 'Infant'],
            ['vacName' => 'MR', 'patientCategory' => 'Adolescent'],
            ['vacName' => 'TD', 'patientCategory' => 'Adolescent'],
            ['vacName' => 'COVID19', 'patientCategory' => 'Adolescent'],
            ['vacName' => 'COVID19', 'patientCategory' => 'Women'],
            ['vacName' => 'TD1', 'patientCategory' => 'Women'],
            ['vacName' => 'TD2', 'patientCategory' => 'Women'],
            ['vacName' => 'TD3', 'patientCategory' => 'Women'],
            ['vacName' => 'TD4', 'patientCategory' => 'Women'],
            ['vacName' => 'TD5', 'patientCategory' => 'Women'],
            ['vacName' => 'BOOSTER', 'patientCategory' => 'Women'],
        ];

        DB::table('immunization')->insert($vaccines);
    }
}
