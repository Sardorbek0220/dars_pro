<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Balance extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'sum',
        'user_id',
    ];

    public function user(){
      return $this->belongsTo(User::class, 'user_id');
    }

    public function b_pluses()
    {
        return $this->hasMany(B_pluse::class);
    }

    public function b_minuses()
    {
        return $this->hasMany(B_minus::class);
    }
}
