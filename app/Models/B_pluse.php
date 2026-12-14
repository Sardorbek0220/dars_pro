<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class B_pluse extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'sum',
        'balance_id',
        'created_at',
        'updated_at',
    ];

    public function balance(){
      return $this->belongsTo(Balance::class, 'balance_id');
    }
}
