<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrenatalRecord extends Model
{
    use HasFactory;


    protected $table = 'prenatal_record';
    protected $primaryKey = 'prenatalID';
  
    protected $fillable = [
        'pID', 
        'visit_date', 
        'weight', 
        'height', 
        'age_of_gestation', 
        'blood_pressure',
        'nutritional_status', 
        'birth_plan', 
        'dental_examination', 
        'laboratory_tests_date',
        'hemoglobin_count', 
        'urinalysis', 
        'complete_blood_count', 
        'sti_syndromic_approach',
        'stool_examination', 
        'acetic_acid_wash', 
        'tetanus_vaccine_date', 
        'treatments',
        'date_returned', 
        'health_service_provider', 
        'remarks'
    ];

    // Relationship with Patient
    public function patient()
    {
        return $this->belongsTo(Patient::class, 'pID', 'pID');
    }

}