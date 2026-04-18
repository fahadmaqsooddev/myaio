<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PsychometricOption extends Model
{
    use HasFactory;

    protected $table = 'psychometric_options';

    protected $fillable = [
        'question_id',
        'option_text',
    ];

    protected $casts = [
        'question_id' => 'integer',
    ];

    public function question()
    {
        return $this->belongsTo(PsychometricQuestion::class, 'question_id');
    }
}
