<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use App\Models\Immunize;
use App\Models\Spouse;
use App\Models\PatientVaccine;
use Carbon\Carbon;


class Patient extends Model
{
    use HasFactory;

    protected $primaryKey = 'pID'; 
    public $incrementing = false; 
    protected $keyType = 'string'; 

    protected $fillable = [
        'firstname',
        'middlename',
        'lastname',
        'suffix',
        'sex',
        'birthdate',
        'age',
        'placeofbirth',
        'civilstatus',
        'contactNumber',
        'address',
        'educational_attainment',
        'employment_status',
        'occupation',
        'PHIC_membership',
        'Family_Position',
        'added_by_id',
        'added_by_role'
    ];

    protected static function boot()
    {   
        parent::boot();
    
        // Automatically set a customized shortened UUID when creating a new record
        static::creating(function ($model) {
            if (empty($model->pID)) {
                $uuid = Str::uuid()->toString();
                $model->pID = 'PX-' . substr($uuid, 0, 8); // first 8 characters
            }
        });

        static::creating(function ($patient) {
            $birthdate = $patient->birthdate instanceof Carbon 
                ? $patient->birthdate->format('Y-m-d')
                : Carbon::parse($patient->birthdate)->format('Y-m-d');
    
            $exists = Patient::whereRaw('LOWER(firstname) = ?', [strtolower($patient->firstname)])
                ->whereRaw('LOWER(middlename) = ?', [strtolower($patient->middlename ?? '')])
                ->whereRaw('LOWER(lastname) = ?', [strtolower($patient->lastname)])
                ->whereDate('birthdate', $birthdate)
                ->exists();
    
            if ($exists) {
                throw new \Exception('Duplicate patient record: Same firstname, middlename, lastname and birthdate combination exists');
            }
        });
    }

    public function getAgeAttribute()
    {
        return Carbon::parse($this->birthdate)->age;
    }

    public function spouse()
    {
        return $this->hasOne(Spouse::class, 'pID', 'pID');
    }

    public function immunizations() {
        return $this->belongsToMany(Immunize::class, 'patient_vaccines', 'pID', 'vacID')
                    ->withPivot('dateGiven', 'given')
                    ->withTimestamps();
    }

    public function prenatalVisits()
    {
        return $this->hasMany(PrenatalRecord::class, 'pID');
    }

    public function healthSurveys()
    {
        return $this->hasMany(HealthSurvey::class, 'pID', 'pID');
    }
   
    public function patientHistory()
    {
        return $this->hasOne(PatientRecord::class, 'pID');
    }

    public function pregnancyHistory()
    {
        return $this->hasMany(PregHistory::class, 'pID', 'pID');
    }

    // In Patient model
    public function addedBy()
    {
        return $this->belongsTo(User::class, 'added_by_id');
    }

    // In User model
    public function addedPatients()
    {
        return $this->hasMany(Patient::class, 'added_by_id');
    }
}
