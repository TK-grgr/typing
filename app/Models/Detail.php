<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Detail extends Model
{
    protected $fillable = [

    'question_id',

    'text',

    'reading',

];

public function question()
{
    return $this->belongsTo(Question::class);
}
}
