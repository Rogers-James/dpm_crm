<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CustomBriefForm extends Model
{
    use SoftDeletes, Notifiable, HasFactory;

    protected $fillable = [
        'form_name',
        'brand_id',
        'service_name',
        'form_schema',
        'created_by',
    ];

    protected $casts = [
        'form_schema' => 'array',
        'created_by' => 'array',
    ];
}
