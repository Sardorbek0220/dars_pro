<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class District extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'name_uz',
        'name_ru',
        'city_id',
        'status_id',
    ];

    public $timestamps = false;

    public function status(){
      return $this->belongsTo(Status::class, 'status_id');
    }

    public function city(){
      return $this->belongsTo(City::class, 'city_id');
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
