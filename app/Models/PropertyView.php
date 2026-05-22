<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PropertyView extends Model
{
    use HasFactory;

    protected $fillable = [
        'property_id',
        'ip_address',
        'user_agent'
    ];

    /**
     * Get the property that the view belongs to.
     */
    public function property()
    {
        return $this->belongsTo(Property::class);
    }
}