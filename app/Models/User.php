<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'firstname',
        'surname',
        'secondname',
        'gender_id',
        'email',
        'password',
        'user_type_id',
        'status_id',
        'comment',
        'tel',
        'description',
        'img_url',
        'city_id',
        'district_id',
        'who',
        'place',
        'img1',
        'img2',
        'img3',
        'telegram',
        'facebook',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function user_type(){
      return $this->belongsTo(User_type::class, 'user_type_id');
    }

    public function status(){
      return $this->belongsTo(Status::class, 'status_id');
    }

    public function gender(){
      return $this->belongsTo(Gender::class, 'gender_id');
    }

    public function city(){
      return $this->belongsTo(City::class, 'city_id');
    }

    public function district(){
      return $this->belongsTo(District::class, 'district_id');
    }

    public function user_detail(){
      return $this->belongsTo(User_detail::class, 'user_detail_id');
    }

    public function news()
    {
        return $this->hasMany(News::class);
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

    public function prices()
    {
        return $this->hasMany(Price::class);
    }

    public function cards()
    {
        return $this->hasMany(Card::class);
    }

    public function balances()
    {
        return $this->hasMany(Balance::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function notif_settings()
    {
        return $this->hasMany(Notif_settings::class);
    }
}
