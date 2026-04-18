<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AlembicVersion extends Model
{
    use HasFactory;

    protected $table = 'alembic_version';

    protected $fillable = [
        'version_num',
    ];

}
