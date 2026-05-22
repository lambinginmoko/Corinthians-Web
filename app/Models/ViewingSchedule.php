<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ViewingSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'property_id',
        'inquirer_name',
        'inquirer_email',
        'inquirer_phone',
        'scheduled_at',
        'status',
        'notes',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
    ];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }
}