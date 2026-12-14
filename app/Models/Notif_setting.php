<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notif_setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'user_id',
        'rate',
        'news',
        'service',
        'app',
    ];

    public function user(){
      return $this->belongsTo(User::class, 'user_id');
    }
}
