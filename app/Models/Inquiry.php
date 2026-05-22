<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Inquiry extends Model
{
    use HasFactory;

    protected $fillable = [
        'property_id',
        'name',
        'email',
        'phone',
        'occupation_type',
        'message',
        'viewing_date',
        'viewing_time',
        'scheduled_at',
        'status',
        'status_change_count', // Track how many times status has been changed
        'inquiry_type', // Add inquiry_type field: 'inquiry' or 'negotiation'
        'negotiation_message', // Add negotiation message field
        'decline_reason', // Add decline reason field
        'confirm_message', // Add confirm message field
        'reschedule_message' // Add reschedule message field
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
    ];

    public function routeNotificationForMail($notification)
    {
        return $this->email;
    }

    /**
     * Get the property that the inquiry belongs to.
     */
    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(InquiryDocument::class);
    }

    /**
     * Get the occupation type display name.
     */
    public function getOccupationTypeNameAttribute()
    {
        $types = [
            'locally_employed' => 'Locally Employed',
            'ofw_seaman' => 'OFW/Seaman',
            'business_owner' => 'Business Owner'
        ];
        
        return $types[$this->occupation_type] ?? $this->occupation_type;
    }

    // Get inquiry type display name
    public function getInquiryTypeNameAttribute()
    {
        $types = [
            'inquiry' => 'Inquiry',
            'negotiation' => 'Negotiation'
        ];
        
        return $types[$this->inquiry_type] ?? $this->inquiry_type;
    }
}