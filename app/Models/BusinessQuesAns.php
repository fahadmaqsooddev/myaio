<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessQuesAns extends Model
{
    protected $table = 'business_ques_ans';
    protected $fillable = [
        'business',
        'project_id',
        'quantity',
        'postDate',
        'questionOption',
        'questionText',
        'answerOption',
        'answerText',
    ];

}
