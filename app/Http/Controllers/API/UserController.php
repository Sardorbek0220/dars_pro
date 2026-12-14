<?php

namespace App\Http\Controllers\API;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Course;
use App\Models\Teach_type;
use App\Models\City;
use Illuminate\Support\Facades\Auth;
use App\Support\Collection;
use App\Models\Category;
use App\Models\District;
use App\Http\Controllers\Controller;

class UserController extends Controller
{
    public function index()
    {
    	$teach_types = Teach_type::get();
        $categoriess = Category::get();
    	$cities = City::get();
        $districts = District::get();
    	$populars = Course::where('status_id', 6)->limit(12)->get();
    	$recommends = Course::where('status_id', 5)->paginate(3);
    	$courses = [];
        $count_t = count(User::where('user_type_id', 5)->get());
        $count_s = count(User::where('user_type_id', 6)->get());
        $count_k = count(User::where('user_type_id', '!=', 5)->orWhere('user_type_id', '!=', 6)->get());
        $count_c = count(Course::get());
        $categories = Category::where('status_id', '!=', 3)->limit(6)->get();

    	$response = [
    		'populars' => $populars,
    		'recommends' => $recommends,
    		'teach_types' => $teach_types,
    		'cities' => $cities,
    		'courses' => $courses,
    		'count_t' => $count_t,
    		'count_s' => $count_s,
    		'count_k' => $count_k,
    		'count_c' => $count_c,
    		'categories' => $categories,
    		'categoriess' => $categoriess,
    		'districts' => $districts
    	];

    	return response($response, 200);
    }

    public function search_course(Request $request, $language)
    {

        $t = $request->teach_type_id;
        $c = $request->city_id;
        $ca = $request->category_id;
        $d = $request->district_id;

        Session::put('search', ['t1'=>$t, 'c1'=>$c, 'ca1'=>$ca, 'd1'=>$d, 't2'=>$t, 'c2'=>$c, 'ca2'=>$ca, 'd2'=>$d, 't3'=>$t, 'c3'=>$c, 'ca3'=>$ca, 'd3'=>$d]);

    	$teach_types = Teach_type::get();
    	$cities = City::get();
    	$populars = Course::where('status_id', 6)->get();
    	$recommends = Course::where('status_id', 5)->get();

    	if ($request->teach_type_id && $request->district_id) {
    		$teach_type = $request->teach_type_id;
    		$city = $request->city_id;
    		$category = $request->category_id;
    		$district = $request->district_id;
    		$courses1 = Course::where('teach_type_id', $teach_type)
		        ->where('category_id', $category)
		        ->join('users', 'courses.user_id', '=', 'users.id')
		        ->where('users.city_id', $city)
		        ->where('users.district_id', $district)
		        ->where('courses.status_id', '!=', '3')
		        ->get();

    	} elseif (!$request->category_id) {
    		$courses1 = Course::where('status_id', '!=', '3')->get();

    	} elseif (!$request->district_id) {
    		$teach_type = $request->teach_type_id;
    		$category = $request->category_id;
    		$courses1 = Course::where('teach_type_id', $teach_type)
		        ->where('category_id', $category)
		        ->where('courses.status_id', '!=', '3')
		        ->get();
    	}

   	    Session::put('data', ['data1'=>$courses1, 'data2'=>$courses1, 'data3'=>$courses1]);
   	    $per_page = 6;
        $courses = (new Collection($courses1))->paginate($per_page);

        $courses->appends(['t'=>$t],['c'=>$c],['ca'=>$ca],['d'=>$d]);

    	$response = [
    		'populars' => $populars,
    		'recommends' => $recommends,
    		'teach_types' => $teach_types,
    		'cities' => $cities,
    		'courses' => $courses,
    		'c' => $c,
    		't' => $t,
    		'ca' => $ca,
    		'd' => $d,
    		'language' => $language
    	];

    	return response($response, 200);
    }
}
