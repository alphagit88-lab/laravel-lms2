<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tuition_classs extends Model
{
    use HasFactory;
    
    protected $table = 'tuition_classs';

    protected $fillable = ['subject', 'grade', 'medium', 'color', 'day', 'start_time', 'user_id'];
    
    public function paid($user_id = null)
    {
        $user_id = $user_id ?? auth()->id();
        return $this->students()->where('user_id', $user_id)->exists();
    }

    public function master()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    
    public function class_contents()
    {
        return $this->hasMany(Class_contents::class, 'tuition_class_id');
    }
    
    public function class_admissions()
    {
        return $this->hasMany(Class_admissions::class, 'tuition_class_id');
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'tuition_class_user', 'tuition_class_id', 'user_id');
    }
    
    public function exam_results()
    {
        return $this->hasMany(Exam_results::class, 'tuition_class_id');
    }
}
