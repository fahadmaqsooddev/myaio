<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FAQ extends Model
{
    use HasFactory;

    protected $table = 'FAQs';

    protected $fillable = [
        'id',
        'question',
        'answer_to_question',
        'created_at',
        'qid',
    ];

    protected $casts = [
        'id' => 'integer',
        'qid' => 'integer',
    ];

    protected $dates = [
        'created_at',
    ];

}
