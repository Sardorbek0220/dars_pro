<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teach_type extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'name_uz',
        'name_ru',
        'status_id',
    ];

    public $timestamps = false;

    public function status(){
      return $this->belongsTo(Status::class, 'status_id');
    }

    public function categories()
	{
		return $this->hasMany(Category::class);
	}

    public function courses()
    {
        return $this->hasMany(Course::class);
    }
}
