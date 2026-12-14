<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'rate',
        'review',
        'comment',
        'course_id',
        'user_id',
        'status_id',
        'created_at',
        'updated_at',
    ];

    public function course(){
      return $this->belongsTo(Course::class, 'course_id');
    }

    public function user(){
      return $this->belongsTo(User::class, 'user_id');
    }

    public function status(){
      return $this->belongsTo(Status::class, 'status_id');
    }
}
