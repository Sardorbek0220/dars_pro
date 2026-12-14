<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'title',
        'description',
        'user_id',
        'status_id',
        'course_id',
        'rate',
        'news',
        'url',
        'app',
        'created_at',
        'updated_at',
    ];

    public function user(){
      return $this->belongsTo(User::class, 'user_id');
    }

    public function status(){
      return $this->belongsTo(Status::class, 'status_id');
    }

    public function course(){
      return $this->belongsTo(Course::class, 'course_id');
    }
}
