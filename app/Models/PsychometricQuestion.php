<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PsychometricQuestion extends Model
{
    use HasFactory;

    protected $table = 'psychometric_questions';

    protected $fillable = [
        'question_text',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function options()
    {
        return $this->hasMany(PsychometricOption::class, 'question_id');
    }

    public function answers()
    {
        return $this->hasMany(PsychometricAnswer::class, 'question_id');
    }
}
