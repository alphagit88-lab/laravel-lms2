<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Class_contents extends Model
{
    use HasFactory;
    
    protected $fillable = ['tuition_class_id', 'title', 'type', 'date', 'url', 'remark', 'scheduled', 'students_arr'];

    public function tuition_class()
    {
        return $this->belongsTo(Tuition_classs::class, 'tuition_class_id');
    }
}
