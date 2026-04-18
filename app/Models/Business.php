<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Business extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'project_id',  // Foreign key to projects table
        'name',
        'description',
        'language',
        'vat_id',
        'tax_id',
        'employee_count',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
 protected $casts = [
    'project_id' => 'integer',     // Cast foreign key to integer
    'vat_id' => 'integer',         // Cast to integer (can be null)
    'tax_id' => 'integer',         // Cast to integer (can be null)
    'employee_count' => 'integer', // Cast to integer (can be null)
    'created_at' => 'datetime',    // Cast to Carbon instance
    'updated_at' => 'datetime',    // Cast to Carbon instance
];

    /**
     * Get the project that owns the business.
     */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * Get the user through the project relationship.
     */
    public function getUserAttribute()
    {
        return $this->project->user;
    }
}