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

    protected $appends = ['service_title_en', 'service_title_fa', 'destination_name_en', 'destination_name_fa'];

    protected $with = ['service', 'destination'];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function destination()
    {
        return $this->belongsTo(Destination::class);
    }

    public function getServiceTitleEnAttribute()
    {
        return $this->service ? $this->service->title_en : null;
    }

    public function getServiceTitleFaAttribute()
    {
        return $this->service ? $this->service->title_fa : null;
    }

    public function getDestinationNameEnAttribute()
    {
        return $this->destination ? $this->destination->name_en : null;
    }

    public function getDestinationNameFaAttribute()
    {
        return $this->destination ? $this->destination->name_fa : null;
    }
}
