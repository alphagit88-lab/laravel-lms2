<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class User_metas extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'grade', 'school', 'birthday', 'medium', 'guardian'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}