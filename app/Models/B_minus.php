<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class B_minus extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'sum',
        'balance_id',
        'course_id',
        'created_at',
        'updated_at',
    ];

    public function balance(){
      return $this->belongsTo(Balance::class, 'balance_id');
    }

    public function course(){
      return $this->belongsTo(Course::class, 'course_id');
    }
}
