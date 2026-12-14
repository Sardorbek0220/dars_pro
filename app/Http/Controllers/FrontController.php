<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\User;
use App\Models\News;
use Illuminate\Support\Facades\DB;
use App\Models\Teach_type;
use App\Models\Category;
use App\Models\District;
use App\Models\City;

class FrontController extends Controller
{
    public function about()
    {
        $count_t = count(User::where('user_type_id', 5)->get());
        $count_s = count(User::where('user_type_id', 6)->get());
        $count_k = count(User::where('user_type_id', '!=', 5)->orWhere('user_type_id', '!=', 6)->get());
        $count_c = count(Course::get());
    	return view('user.front.about', compact('count_t', 'count_s', 'count_k', 'count_c'));
    }
    public function repititor()
    {
        $teach_types = Teach_type::get();
        $cities = City::get();
        $categoriess = Category::get();
        $districts = District::get();
        $repititors = Course::where('teach_type_id', 1)
            ->join('users', 'courses.user_id', '=', 'users.id')
            ->select('users.id as user_id', 'users.img_url as img_url', 'users.firstname as firstname', 'users.secondname as secondname', 'users.surname as surname', 'courses.img_url as course_img', 'courses.title_ru as title_ru', 'courses.title_uz as title_uz', 'courses.description_ru as description_ru', 'courses.description_uz as description_uz', 'courses.id as course_id')
            ->where('courses.status_id', '!=', '3')
            ->get();
    	return view('user.front.repititor', compact('repititors', 'cities', 'teach_types', 'categoriess', 'districts'));
    }

    // public function search_repititor(Request $request)
    // {
    //     $teach_types = Teach_type::get();
    //     $cities = City::get();
        
    //     if ($request->teach_type_id && $request->district_id) {
    //         $teach_type = $request->teach_type_id;
    //         $city = $request->city_id;
    //         $category = $request->category_id;
    //         $district = $request->district_id;
    //         $repititors = Course::where('teach_type_id', $teach_type)
    //             ->where('category_id', $category)
    //             ->join('users', 'courses.user_id', '=', 'users.id')
    //             ->where('users.city_id', $city)
    //             ->where('users.district_id', $district)
    //             ->where('courses.status_id', '!=', '4')
    //             ->paginate(9);

    //     } elseif (!$request->category_id) {
    //         $repititors = Course::where('status_id', '!=', '4')->paginate(9);

    //     } elseif (!$request->district_id) {
    //         $teach_type = $request->teach_type_id;
    //         $category = $request->category_id;
    //         $repititors = Course::where('teach_type_id', $teach_type)
    //             ->where('category_id', $category)
    //             ->where('courses.status_id', '!=', '4')
    //             ->paginate(9);
    //     }


    //     return view('user.front.repititor', compact('repititors', 'cities', 'teach_types'));
    // }
    
    public function repititor_popular()
    {
        $categoriess = Category::get();
        $districts = District::get();
        $teach_types = Teach_type::get();
        $cities = City::get();
        $repititors = Course::where('teach_type_id', 1)
            ->join('users', 'courses.user_id', '=', 'users.id')
            ->select('users.id as user_id', 'users.img_url as img_url', 'users.firstname as firstname', 'users.secondname as secondname', 'users.surname as surname', 'courses.img_url as course_img', 'courses.title_ru as title_ru', 'courses.title_uz as title_uz', 'courses.description_ru as description_ru', 'courses.description_uz as description_uz', 'courses.id as course_id')
            ->where('courses.status_id', 6)
            ->get();
       
        return view('user.front.repititor', compact('repititors', 'cities', 'teach_types', 'categoriess', 'districts'));
    }

    public function repititor_recommend()
    {
        $categoriess = Category::get();
        $districts = District::get();
        $teach_types = Teach_type::get();
        $cities = City::get();
        $repititors = Course::where('teach_type_id', 1)
            ->join('users', 'courses.user_id', '=', 'users.id')
            ->select('users.id as user_id', 'users.img_url as img_url', 'users.firstname as firstname', 'users.secondname as secondname', 'users.surname as surname', 'courses.img_url as course_img', 'courses.title_ru as title_ru', 'courses.title_uz as title_uz', 'courses.description_ru as description_ru', 'courses.description_uz as description_uz', 'courses.id as course_id')
            ->where('courses.status_id', 5)
            ->get();
       
        return view('user.front.repititor', compact('repititors', 'cities', 'teach_types', 'categoriess', 'districts'));
    }

    public function repititor_new()
    {
        $categoriess = Category::get();
        $districts = District::get();
        $teach_types = Teach_type::get();
        $cities = City::get();
        $repititors = Course::where('teach_type_id', 1)
            ->join('users', 'courses.user_id', '=', 'users.id')
            ->select('users.id as user_id', 'users.img_url as img_url', 'users.firstname as firstname', 'users.secondname as secondname', 'users.surname as surname', 'courses.img_url as course_img', 'courses.title_ru as title_ru', 'courses.title_uz as title_uz', 'courses.description_ru as description_ru', 'courses.description_uz as description_uz', 'courses.id as course_id')
            ->where('courses.status_id', '!=', '4')
            ->orderBy('courses.id', 'desc')
            ->get();
       
        return view('user.front.repititor', compact('repititors', 'cities', 'teach_types', 'categoriess', 'districts'));
    }

    public function trener()
    {
        $teach_types = Teach_type::get();
        $categoriess = Category::get();
        $districts = District::get();
        $cities = City::get();
        $treners = Course::where('teach_type_id', 2)
            ->join('users', 'courses.user_id', '=', 'users.id')
            ->select('users.id as user_id', 'users.img_url as img_url', 'users.firstname as firstname', 'users.secondname as secondname', 'users.surname as surname', 'courses.img_url as course_img', 'courses.title_ru as title_ru', 'courses.title_uz as title_uz', 'courses.description_ru as description_ru', 'courses.description_uz as description_uz', 'courses.id as course_id')
            ->where('courses.status_id', '!=', '3')
            ->get();
            
    	return view('user.front.trener', compact('treners', 'cities', 'teach_types', 'categoriess', 'districts'));
    }

    // public function search_trener(Request $request)
    // {
    //     $teach_types = Teach_type::get();
    //     $cities = City::get();
        
    //     if ($request->teach_type_id && $request->district_id) {
    //         $teach_type = $request->teach_type_id;
    //         $city = $request->city_id;
    //         $category = $request->category_id;
    //         $district = $request->district_id;
    //         $treners = Course::where('teach_type_id', $teach_type)
    //             ->where('category_id', $category)
    //             ->join('users', 'courses.user_id', '=', 'users.id')
    //             ->where('users.city_id', $city)
    //             ->where('users.district_id', $district)
    //             ->where('courses.status_id', '!=', '4')
    //             ->paginate(9);

    //     } elseif (!$request->category_id) {
    //         $treners = Course::where('status_id', '!=', '4')->paginate(9);

    //     } elseif (!$request->district_id) {
    //         $teach_type = $request->teach_type_id;
    //         $category = $request->category_id;
    //         $treners = Course::where('teach_type_id', $teach_type)
    //             ->where('category_id', $category)
    //             ->where('courses.status_id', '!=', '4')
    //             ->paginate(9);
    //     }


    //     return view('user.front.trener', compact('treners', 'cities', 'teach_types'));
    // }
    
    public function trener_popular()
    {
        $teach_types = Teach_type::get();
        $categoriess = Category::get();
        $districts = District::get();
        $cities = City::get();
        $treners = Course::where('teach_type_id', 2)
            ->join('users', 'courses.user_id', '=', 'users.id')
            ->select('users.id as user_id', 'users.img_url as img_url', 'users.firstname as firstname', 'users.secondname as secondname', 'users.surname as surname', 'courses.img_url as course_img', 'courses.title_ru as title_ru', 'courses.title_uz as title_uz', 'courses.description_ru as description_ru', 'courses.description_uz as description_uz', 'courses.id as course_id')
            ->where('courses.status_id', 6)
            ->get();
       
        return view('user.front.trener', compact('treners', 'cities', 'teach_types', 'categoriess', 'districts'));
    }

    public function trener_recommend()
    {
        $teach_types = Teach_type::get();
        $categoriess = Category::get();
        $districts = District::get();
        $cities = City::get();
        $treners = Course::where('teach_type_id', 2)
            ->join('users', 'courses.user_id', '=', 'users.id')
            ->select('users.id as user_id', 'users.img_url as img_url', 'users.firstname as firstname', 'users.secondname as secondname', 'users.surname as surname', 'courses.img_url as course_img', 'courses.title_ru as title_ru', 'courses.title_uz as title_uz', 'courses.description_ru as description_ru', 'courses.description_uz as description_uz', 'courses.id as course_id')
            ->where('courses.status_id', 5)
            ->get();
       
        return view('user.front.trener', compact('treners', 'cities', 'teach_types', 'categoriess', 'districts'));
    }

    public function trener_new()
    {
        $teach_types = Teach_type::get();
        $categoriess = Category::get();
        $districts = District::get();
        $cities = City::get();
        $treners = Course::where('teach_type_id', 2)
            ->join('users', 'courses.user_id', '=', 'users.id')
            ->select('users.id as user_id', 'users.img_url as img_url', 'users.firstname as firstname', 'users.secondname as secondname', 'users.surname as surname', 'courses.img_url as course_img', 'courses.title_ru as title_ru', 'courses.title_uz as title_uz', 'courses.description_ru as description_ru', 'courses.description_uz as description_uz', 'courses.id as course_id')
            ->where('courses.status_id', '!=', '3')
            ->orderBy('courses.id', 'asc')
            ->get();
       
        return view('user.front.trener', compact('treners', 'cities', 'teach_types', 'categoriess', 'districts'));
    }

    public function news()
    {
        $news = News::where('status_id', 2)->paginate(9);
    	return view('user.front.news', compact('news'));
    }

    public function news_single($language, $id)
    {
        $new = News::find($id);
        return view('user.front.new_single', compact('new', 'language'));
    }

    public function contact()
    {
    	return view('user.front.contact');
    }

    public function author_course($language, $id)
    {
        $author_course = Course::find($id);
        $tags = $author_course->tags;
        if($tags==null){
           $tag = ''; 
        }else{
           $tag = explode(" ", $tags); 
        }
        $user_id = $author_course->user_id;
        $courses = Course::where('status_id', '=', '2')->orWhere('user_id', '=', $user_id)->paginate(6,['id', 'title_ru', 'title_uz', 'img_url', 'description_ru', 'description_uz']);
       
        return view('user.front.author_course', compact('author_course', 'tag', 'courses', 'language'));
    }
    public function author($language, $id)
    {
        $user = User::find($id);
        // dd($user->id);
        $count_co = count(Course::where('user_id', $user->id)->get());
        // $count_s = count(Course::where())
        $courses = Course::where('user_id', '=', $user->id)->paginate(3,['id', 'title_ru', 'title_uz', 'img_url', 'description_ru', 'description_uz']);
        return view('user.front.author', compact('user', 'courses', 'language', 'count_co'));
    }
}
