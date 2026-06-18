<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categorys extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'file', 'order_no', 'channel_id'];
    
    public function getFileAttribute($value)
    {
        return $value ? url('/') . $value : null;
    }

    public function channel()
    {
        return $this->belongsTo(Channels::class, 'channel_id');
    }

}
