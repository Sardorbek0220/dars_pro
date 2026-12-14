<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'name_uz',
        'name_ru',
        'teach_type_id',
        'status_id',
    ];

    public $timestamps = false;

    public function status(){
      return $this->belongsTo(Status::class, 'status_id');
    }

    public function teach_type(){
      return $this->belongsTo(Teach_type::class, 'teach_type_id');
    }

    public function sub_categories()
	{
		return $this->hasMany(Sub_category::class);
	}

    public function courses()
    {
        return $this->hasMany(Course::class);
    }
}
