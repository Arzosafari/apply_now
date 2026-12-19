<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    use HasFactory;

    protected $table = 'consultations';

    protected $fillable = [
        'reference', 'full_name', 'email', 'phone',
        'contact_method', 'service_id', 'destination_id',
        'education_level', 'message', 'preferred_date',
        'privacy_consent', 'status', 'source',
    ];

    protected $casts = [
        'preferred_date' => 'date',
        'privacy_consent' => 'boolean',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function destination()
    {
        return $this->belongsTo(Destination::class);
    }
}
