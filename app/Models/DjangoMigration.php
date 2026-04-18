<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DjangoMigration extends Model
{
    use HasFactory;

    protected $table = 'django_migrations';

    protected $fillable = [
        'id',
        'app',
        'name',
        'applied',
    ];

    protected $casts = [
        'id' => 'integer',
    ];

    protected $dates = [
        'applied',
    ];

}
