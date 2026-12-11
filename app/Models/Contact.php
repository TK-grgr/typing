<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $fillable = [
    'title',
    'user_id',
    'type',
    'opinion',
    'status',
];
public function user()
    {
        return $this->belongsTo(User::class);
    }
}
