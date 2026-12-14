<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'name',
    ];
    
    public function users()
	{
		return $this->hasMany(User::class);
	}

	public function news()
	{
		return $this->hasMany(News::class);
	}

	public function cities()
	{
		return $this->hasMany(City::class);
	}

	public function districts()
	{
		return $this->hasMany(District::class);
	}

	public function teach_types()
	{
		return $this->hasMany(Teach_type::class);
	}

	public function categories()
	{
		return $this->hasMany(Category::class);
	}

	public function courses()
	{
		return $this->hasMany(Course::class);
	}

	public function requests()
    {
        return $this->hasMany(Request::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    public function cards()
    {
        return $this->hasMany(Card::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }
}
