<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TpdFeedback extends Model
{
    use HasFactory;

    protected $table = 'tpd_feedback';

    protected $fillable = [
        'name',
        'sub_county_id',
        'feedback',
    ];

    public function subCounty()
    {
        return $this->belongsTo(SubCounty::class, 'sub_county_id');
    }
}