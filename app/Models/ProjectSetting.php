<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectSetting extends Model  // CHANGED: Class name from WebsiteSetting to ProjectSetting
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'project_id',  // CHANGED: From website_id to project_id
        'gsc_property',
        'google_business',
        'business_description',
        'language',
        'ai_model',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the project that owns the settings.  // CHANGED: Comment from website to project
     */
    public function project(): BelongsTo  // CHANGED: Method name from website() to project()
    {
        return $this->belongsTo(Project::class);  // CHANGED: From Website::class to Project::class
    }
}