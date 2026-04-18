<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PsychometricAnswer extends Model
{
    use HasFactory;

    protected $table = 'psychometric_answers';

    protected $fillable = [
        'user_id',
        'question_id',
        'option_id',
    ];

    protected $casts = [
        'user_id'     => 'integer',
        'question_id' => 'integer',
        'option_id'   => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function question()
    {
        return $this->belongsTo(PsychometricQuestion::class, 'question_id');
    }

    public function option()
    {
        return $this->belongsTo(PsychometricOption::class, 'option_id');
    }
}
