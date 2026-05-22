<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subdivision extends Model
{
    use HasFactory;

    protected $fillable = [
        'developer_name', // kept for backward compatibility
        'developer_id',   // normalized link
        'subdivision_name',
        'location',
    ];

    // Relationships
    public function properties()
    {
        return $this->hasMany(Property::class);
    }

    public function developer()
    {
        return $this->belongsTo(Developer::class);
    }

    // Accessor for full subdivision name
    public function getFullNameAttribute()
    {
        return $this->subdivision_name . ' by ' . $this->developer_name;
    }

    // Scope for filtering by location
    public function scopeByLocation($query, $location)
    {
        return $query->where('location', 'like', '%' . $location . '%');
    }
}