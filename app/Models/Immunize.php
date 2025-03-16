<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\PatientVaccine;

class Immunize extends Model {
    use HasFactory;

    protected $table = 'immunization';
    protected $primaryKey = 'vacID';
    public $timestamps = false;

    public function patients() {
        return $this->belongsToMany(Patient::class, 'patient_vaccines', 'vacID', 'pID')
                    ->withPivot('dateGiven', 'given')
                    ->withTimestamps();
    }

    public function patientVaccines()
    {
        return $this->hasMany(PatientVaccine::class, 'vacID', 'vacID');
    }
}
