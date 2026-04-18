<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DjangoContentType extends Model
{
    use HasFactory;

    protected $table = 'django_content_type';

    protected $fillable = [
        'id',
        'app_label',
        'model',
    ];

    protected $casts = [
        'id' => 'integer',
    ];

    // Relationships
    public function permissions()
    {
        return $this->hasMany(AuthPermission::class, 'content_type_id');
    }

    public function adminLogs()
    {
        return $this->hasMany(DjangoAdminLog::class, 'content_type_id');
    }
}
