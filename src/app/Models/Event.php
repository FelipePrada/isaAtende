<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'image_path',
        'event_date',
        'ticket_quantity',
        'location',
        'is_active',
        'description',
    ];

    public function users()
    {
        return $this->belongsToMany(User::class, 'event_registrations')
                    ->withPivot('ticket_code', 'registered_at', 'present')
                    ->withTimestamps();
    }
}