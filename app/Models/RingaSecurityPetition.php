<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class RingaSecurityPetition extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'tsc_number',
        'sub_county_id',
        'phone_number',
        'school_name',
        'school_level',
        'comment',
        'signature_path',
        'verification_code',
        'verified_at',
        'ip_address',
        'user_agent',
        'integrity_hash',
        'consent_given',
    ];

    protected $casts = [
        'verified_at'   => 'datetime',
        'consent_given' => 'boolean',
    ];

    protected $hidden = [
        'verification_code',
        'ip_address',
        'user_agent',
    ];

    public function subCounty()
    {
        return $this->belongsTo(SubCounty::class, 'sub_county_id');
    }

    public function scopeVerified($query)
    {
        return $query->whereNotNull('verified_at');
    }

    public function getSchoolLevelLabelAttribute(): string
    {
        return match ($this->school_level) {
            'junior_school' => 'Junior School',
            'senior_school' => 'Senior School',
            default         => ucfirst(str_replace('_', ' ', $this->school_level)),
        };
    }

    public function getSignatureBase64Attribute(): ?string
    {
        if (! $this->signature_path || ! Storage::disk('local')->exists($this->signature_path)) {
            return null;
        }

        return 'data:image/png;base64,' . base64_encode(Storage::disk('local')->get($this->signature_path));
    }

    public function getPublicNameAttribute(): string
    {
        $parts = preg_split('/\s+/', trim($this->full_name));
        if (count($parts) <= 1) {
            return $this->full_name;
        }

        return strtoupper(mb_substr($parts[0], 0, 1) . '. ' . end($parts));
    }
}
