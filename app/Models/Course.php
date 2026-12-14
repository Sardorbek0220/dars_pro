<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'title_uz',
        'title_ru',
        'teach_type_id',
        'category_id',
        'sub_category_id',
        'description_uz',
        'description_ru',
        'comment',
        'img_url',
        'online',
        'athome',
        'status_id',
        'user_id',
        'created_at',
        'updated_at',
        'for_search',
        'days',
        'hours',
        'tags',
        'language_id',
    ];

    public function status(){
      return $this->belongsTo(Status::class, 'status_id');
    }

    public function language(){
      return $this->belongsTo(Language::class, 'language_id');
    }

    public function user(){
      return $this->belongsTo(User::class, 'user_id');
    }

    public function sub_category(){
      return $this->belongsTo(Sub_category::class, 'sub_category_id');
    }

    public function category(){
      return $this->belongsTo(Category::class, 'category_id');
    }

    public function teach_type(){
      return $this->belongsTo(Teach_type::class, 'teach_type_id');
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

    public function views()
    {
        return $this->hasMany(View::class);
    }

    public function recommendations()
    {
        return $this->hasMany(Recommendation::class);
    }

    public function b_minuses()
    {
        return $this->hasMany(B_minus::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }
}
