<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sub_category extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'name_uz',
        'name_ru',
        'category_id',
        'status_id',
    ];

    public $timestamps = false;

    public function status(){
      return $this->belongsTo(Status::class, 'status_id');
    }

    public function category(){
      return $this->belongsTo(Category::class, 'category_id');
    }

    public function courses()
    {
        return $this->hasMany(Course::class);
    }
}
