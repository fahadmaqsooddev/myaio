<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PlanFeature extends Model
{
    use HasFactory;

    protected $table = 'plan_features';

    protected $fillable = [
        'id',
        'plan_id',
        'feature_id',
        'value',
        'unit',
        'resolution',
        'notes',
        'quantity',
    ];

    protected $casts = [
        'id' => 'integer',
        'plan_id' => 'integer',
        'feature_id' => 'integer',
    ];

}
