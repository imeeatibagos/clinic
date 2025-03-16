<?php

use Illuminate\Database\Eloquent\Model;

class PatientVaccine extends Model
{
    protected $table = 'patient_vaccines';

    public function vaccine()
    {
        return $this->belongsTo(Immunize::class, 'vacID', 'vacID');
    }
}
