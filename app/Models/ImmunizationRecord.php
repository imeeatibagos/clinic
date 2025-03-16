<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ImmunizationRecord extends Model {
    use HasFactory;

    protected $table = 'immunization_records';

    protected $fillable = [
        'pID',
        'motherName',
        'fatherName',
        'birthWeight',
        'birthHeight',
        'doses',
        'remarks',
    ];

    // ✅ Relationship to Patient
    public function patient() {
        return $this->belongsTo(Patient::class, 'pID', 'pID');
    }

    // ✅ Relationship to Vaccines (Immunize table)
    public function vaccines() {
        return $this->belongsToMany(Immunize::class, 'patient_vaccines', 'pvID', 'vacID')
                    ->withPivot('dateGiven', 'given')
                    ->withTimestamps();
    }
}
