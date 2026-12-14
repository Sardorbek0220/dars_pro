<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Change extends Model
{

    protected $fillable = [
    	'id',
		'email',
		'random',
		'password',
		'created_at',
		'updated_at',
	];
}
