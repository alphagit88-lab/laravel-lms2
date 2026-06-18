<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Class_admissions extends Model
{
    use HasFactory;
    
    protected $fillable = ['tuition_class_id', 'user_id', 'approved'];

    public function student()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    
    public function tuition_class()
    {
        return $this->belongsTo(Tuition_classs::class, 'tuition_class_id');
    }
}
