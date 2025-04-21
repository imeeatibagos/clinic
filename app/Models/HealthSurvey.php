<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HealthSurvey extends Model
{
    use HasFactory;

    protected $primaryKey = 'hsID'; // Primary key (auto-incrementing integer)
    protected $table = 'health_surveys'; // Specify the table name

    protected $fillable = [
        'pID', // UUID
        'systolic',
        'diastolic',
        'WT',
        'HT',
        'BMI',
        'WAIST',
        'RR',
        'TEMP',
        'FBS',
        'survey_date',
    ];

    // Define the relationship with the Patient model
    public function patient()
    {
        return $this->belongsTo(Patient::class, 'pID', 'pID');
    }
}