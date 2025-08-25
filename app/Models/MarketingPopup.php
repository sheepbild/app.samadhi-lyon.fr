<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MarketingPopup extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [];
    protected $connection = 'objects';

    protected $casts = [
        'is_active' => 'boolean',
        'display_delay' => 'integer',
    ];
}