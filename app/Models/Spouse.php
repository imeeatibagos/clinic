<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Spouse extends Model
{
    use HasFactory;

    protected $table = 'spouse';

    protected $primaryKey = 'sID';

    protected $fillable = [
        'pID', 'firstname', 'middlename', 'lastname', 'suffix', 'age', 'birthdate', 'occupation'
    ];

    public function patient()
{
    return $this->belongsTo(Patient::class, 'pID', 'pID');
}
}
