<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'remember_token',
        'prof_pic',
        'role',
        'google_id',
        'switch_as',
        'deleted',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

     /**
     * Get the identifier that will be stored in the subject claim of the JWT.
     *
     * @return mixed
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array
     */
    public function getJWTCustomClaims()
    {
        return [];
    }

    public function getIsSupAdminAttribute()
    {
        return $this->role == 1; // Super Admin Role
    }
    public function getIsTMasterAttribute()
    {
        return $this->role == 3; // Tuition Master Role
    }
    public function getIsStudentAttribute()
    {
        return $this->role == 5; // Student Role
    }

    public function user_metas()
    {
        return $this->hasOne(User_metas::class, 'user_id');
    }
    
    public function tuition_classs()
    {
        return $this->hasMany(Tuition_classs::class, 'user_id');
    }
    
    public function class_admissions()
    {
        return $this->hasMany(Class_admissions::class, 'user_id');
    }
    
    public function student_classs(): BelongsToMany
    {
        return $this->belongsToMany(Tuition_classs::class, 'tuition_class_user', 'user_id', 'tuition_class_id');
    }
    
    public function exam_results()
    {
        return $this->hasMany(Exam_results::class, 'user_id');
    }
    
    
    public function getStuFilteredClassesAttribute()
    {
        $medium = $this->user_metas?->medium;
        $grade = $this->user_metas?->grade;
    
        $subjects = Tuition_classs::query();
    
        $subjects = $subjects->where('medium', $medium)->where('grade', $grade);
    
        return $subjects->get();
    }
}
