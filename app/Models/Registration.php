<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    protected $fillable = [
        'patient_id',
        'treatment_id',
        'tanggal_kunjungan',
        'jam_kunjungan',
        'keluhan',
        'status_pendaftaran',
    ];
    public function patient()
{
    return $this->belongsTo(Patient::class);
}

public function treatment()
{
    return $this->belongsTo(Treatment::class);
}
}