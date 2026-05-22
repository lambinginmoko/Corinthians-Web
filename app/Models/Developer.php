<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Developer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'logo_path',
    ];

    public function subdivisions()
    {
        return $this->hasMany(Subdivision::class);
    }

    public function properties()
    {
        return $this->hasManyThrough(Property::class, Subdivision::class, 'developer_id', 'subdivision_id');
    }

    // Auto-update developer_name in subdivisions when developer name changes
    protected static function booted()
    {
        static::updated(function ($developer) {
            if ($developer->isDirty('name')) {
                $developer->subdivisions()->update(['developer_name' => $developer->name]);
            }
        });
    }
}


