<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class City extends Model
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

    public function districts()
    {
        return $this->hasMany(District::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
