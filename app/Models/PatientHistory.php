<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatientHistory extends Model
{
    use HasFactory;

    protected $primaryKey = 'patient_history_ID';
    protected $table = 'patient_history';

    protected $fillable = [
        'pID',
        'HPN',
        'DM',
        'pastIllnesses',
        'previous_hospitalization',
        'previous_surgeries',
        'known_allergies',
        'personal_smoking',
        'personal_stickperday',
        'personal_drinking',
        'personal_bottleperday',
        'personal_substanceAbuse',
        'fam_HPN',
        'fam_DM',
        'fam_Cardiac_Dse',
        'fam_Others',
    ];

    // Define relationship to Patient
    public function patient()
    {
        return $this->belongsTo(Patient::class, 'pID');
    }
}
