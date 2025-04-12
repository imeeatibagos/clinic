<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PregHistory extends Model
{
    use HasFactory;

    protected $table = 'pregHistory';
    protected $primaryKey = 'pregID';
    public $incrementing = true;

    protected $fillable = [
        'pID',
        'G',
        'P',
        'Term',
        'Preterm',
        'Abortion',
        'Living',
        'dateof_abortion',
        'dateof_last_delivery',
        'LMP',
        'EDC',
        'familyplanningmethod',
        'remarks'
    ];

    /**
     * Define the relationship with the Patient model
     */
    public function patient()
    {
        return $this->belongsTo(Patient::class, 'pID', 'pID');
    }


}