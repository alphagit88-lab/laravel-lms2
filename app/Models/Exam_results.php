<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exam_results extends Model
{
    use HasFactory;
    
    protected $fillable = ['tuition_class_id', 'user_id', 'year', 'term', 'marks', 'file'];

    public function tuition_class()
    {
        return $this->belongsTo(Tuition_classs::class, 'tuition_class_id');
    }
    
    public function student()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
