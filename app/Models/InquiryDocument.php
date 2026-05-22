<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InquiryDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'inquiry_id',
        'document_type',
        'file_path',
        'original_name'
    ];

    public function inquiry()
    {
        return $this->belongsTo(Inquiry::class);
    }
    
    public function getDocumentTypeNameAttribute()
    {
        $types = [
            'proof_income' => 'Proof of Income & Employment',
            'proof_billing' => 'Proof of Billing',
            'valid_ids' => 'Valid IDs',
            'birth_marriage_cert' => 'Birth/Marriage Certificate'
        ];
        
        return $types[$this->document_type] ?? $this->document_type;
    }
}