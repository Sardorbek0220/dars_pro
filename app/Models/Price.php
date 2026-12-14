<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Price extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'price',
        'user_id',
        'user_type_id',
        'category_id',
        'sub_category_id',
        'created_at',
        'updated_at',
    ];

    public function user_type(){
      return $this->belongsTo(User_type::class, 'user_type_id');
    }

    public function user(){
      return $this->belongsTo(User::class, 'user_id');
    }
}
