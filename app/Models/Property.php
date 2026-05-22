<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Property extends Model
{
    use HasFactory;

    protected $fillable = [
        'description',
        'subdivision_id',
        'house_model_name',
        'price',
        'lot_square_meters',
        'floor_square_meters',
        'unit_specifications',
        'address',
        'status',
        'total_contract_price',
        'reservation_fee',
        'net_downpayment',
        'loan_amount',
        'monthly_amortization',
        'required_income',
    ];

   protected $casts = [
    'unit_specifications' => 'array',
    'total_contract_price' => 'decimal:2',
    'reservation_fee' => 'decimal:2',
    'net_downpayment' => 'decimal:2',
    'loan_amount' => 'decimal:2',
    'monthly_amortization' => 'decimal:2',
    'required_income' => 'decimal:2',
];

    // Relationships
    public function subdivision()
    {
        return $this->belongsTo(Subdivision::class);
    }

    public function images()
    {
        return $this->hasMany(PropertyImage::class)->orderBy('order');
    }

    public function views()
    {
        return $this->hasMany(PropertyView::class);
    }

    public function inquiries()
    {
        return $this->hasMany(Inquiry::class);
    }

    // Accessors
    public function getLocationAttribute()
    {
        return $this->subdivision ? $this->subdivision->location : null;
    }

    public function getDeveloperNameAttribute()
    {
        return $this->subdivision ? $this->subdivision->developer_name : null;
    }

    public function getSubdivisionNameAttribute()
    {
        return $this->subdivision ? $this->subdivision->subdivision_name : null;
    }

    // Check if property has financing data
   public function hasFinancingData()
{
    return ($this->total_contract_price > 0) ||
           ($this->reservation_fee > 0) ||
           ($this->net_downpayment > 0) ||
           ($this->loan_amount > 0) ||
           ($this->monthly_amortization > 0) ||
           ($this->required_income > 0);
}

    // Auto-delete images when property is deleted
    protected static function booted()
    {
        static::deleting(function ($property) {
            foreach ($property->images as $image) {
                if (Storage::disk('public')->exists($image->path)) {
                    Storage::disk('public')->delete($image->path);
                }
                $image->delete();
            }
        });
    }
}