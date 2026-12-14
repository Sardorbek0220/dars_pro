<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'title_uz',
        'title_ru',
        'description_uz',
        'description_ru',
        'text_uz',
        'text_ru',
        'img_url',
        'status_id',
        'user_id',
    ];

    public function user(){
      return $this->belongsTo(User::class, 'user_id');
    }

    public function status(){
      return $this->belongsTo(Status::class, 'status_id');
    }
}
