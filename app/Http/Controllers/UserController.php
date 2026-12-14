<?php

namespace App\Http\Controllers;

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
    	return view('user.index_new', compact('populars', 'recommends', 'teach_types', 'cities', 'courses', 'count_t', 'count_s', 'count_k', 'count_c', 'categories', 'categoriess', 'districts'));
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

   	    // session()->flash('data1', $courses);
   	    // session()->flash('data2', $courses);
   	    // session()->flash('data3', $courses);

   	    Session::put('data', ['data1'=>$courses1, 'data2'=>$courses1, 'data3'=>$courses1]);
   	    $per_page = 6;
        $courses = (new Collection($courses1))->paginate($per_page);

        $courses->appends(['t'=>$t],['c'=>$c],['ca'=>$ca],['d'=>$d]);

    	return view('user.search', compact('populars', 'recommends', 'teach_types', 'cities', 'courses', 'c', 't', 'ca', 'd', 'language'));
    }

    public function course_popular()
    {
    	$t = Session::get('search')['t1'];
        $c = Session::get('search')['c1'];
        $ca = Session::get('search')['ca1'];
        $d = Session::get('search')['d1'];

        $teach_types = Teach_type::get();
        $cities = City::get();
        $course = Session::get('data')['data1'];
       	$course1 = $course->where('status_id', 6);

       	$per_page = 6;
        $courses = (new Collection($course1))->paginate($per_page);
        
        // dd();
        $courses->appends(['t'=>$t],['c'=>$c],['ca'=>$ca],['d'=>$d]);
       	// dd($courses);
        return view('user.search', compact('courses', 'teach_types', 'cities', 'c', 't', 'ca', 'd'));
    }

    public function course_recommend()
    {
    	$t = Session::get('search')['t2'];
        $c = Session::get('search')['c2'];
        $ca = Session::get('search')['ca2'];
        $d = Session::get('search')['d2'];

        $teach_types = Teach_type::get();
        $cities = City::get();
        // $course = session('data2');
        $course = Session::get('data')['data2'];
       	$course1 = $course->where('status_id', 5);

       	$per_page = 6;
        $courses = (new Collection($course1))->paginate($per_page);

        $courses->appends(['t'=>$t],['c'=>$c],['ca'=>$ca],['d'=>$d]);
       	// dd($courses);
        return view('user.search', compact('courses', 'teach_types', 'cities', 'c', 't', 'ca', 'd'));
    }

    public function course_new()
    {
    	$t = Session::get('search')['t3'];
        $c = Session::get('search')['c3'];
        $ca = Session::get('search')['ca3'];
        $d = Session::get('search')['d3'];

        $teach_types = Teach_type::get();
        $cities = City::get();
        $course = Session::get('data')['data3'];
       	$course1 = $course->sortByDesc('id');

       	$per_page = 6;
        $courses = (new Collection($course1))->paginate($per_page);
        
        $courses->appends(['t'=>$t],['c'=>$c],['ca'=>$ca],['d'=>$d]);
       	// dd($courses);
        return view('user.search', compact('courses', 'teach_types', 'cities', 'c', 't', 'ca', 'd'));
    }

    public function register()
    {
    	return view('user.register');
    }

    public function store(Request $request, $language)
	{
	    $request->validate([
	      'firstname'=>'required',
	      'email'=>'required|email|unique:users',
	      'password'=>'required|confirmed',
	    ]);

	    $user = User::create([
	      'firstname' => $request->firstname,
	      'email' => $request->email,
	      'password' => bcrypt($request->password),
	    ]);

	    // dd($users);

	    Auth::login($user);
	    return redirect()->route('home', app()->getLocale());
	}

	public function signup_stu()
    {
    	return view('user.signup_stu');
    }

    public function signup_stu_store(Request $request, $language)
	{
	    $request->validate([
	      'firstname'=>'required',
	      'email'=>'required|email|unique:users',
	      'password'=>'required|confirmed',
	    ]);

	    $user = User::create([
	      'firstname' => $request->firstname,
	      'email' => $request->email,
	      'password' => bcrypt($request->password),
	      'user_type_id' => 6,
	      'status_id' => 2,
	    ]);

	    // dd($users);

	    Auth::login($user);
	    return redirect()->route('home', app()->getLocale());
	}

	public function signup_tea()
    {
    	return view('user.signup_tea');
    }

    public function signup_tea_store(Request $request, $language)
	{
	    $request->validate([
	      'firstname'=>'required',
	      'email'=>'required|email|unique:users',
	      'password'=>'required|confirmed',
	    ]);

	    $user = User::create([
	      'firstname' => $request->firstname,
	      'email' => $request->email,
	      'password' => bcrypt($request->password),
	      'user_type_id' => 5,
	      'status_id' => 2,
	    ]);

	    // dd($users);

	    Auth::login($user);
	    return redirect()->route('home', app()->getLocale());
	}

    public function login()
    {
    	return view('user.login');
    }

    public function login_store(Request $request, $language)
    {
    	$request->validate([
	      'email'=>'required|email',
	      'password'=>'required',
	    ]);

	    if(Auth::attempt([
	      'email'=>$request->email,
	      'password'=>$request->password,
	    ])) {
	      if(Auth::user()->user_type_id==2){
	        return redirect()->route('home', app()->getLocale());
	      }else if(Auth::user()->user_type_id==5 && Auth::user()->status_id==2){
	      	return redirect()->route('home', app()->getLocale());
	      }else if(Auth::user()->user_type_id==6){
	      	return redirect()->route('home', app()->getLocale());
	      }else if(Auth::user()->user_type_id==4 && Auth::user()->status_id==2){
	      	return redirect()->route('economist.main', app()->getLocale());
	      }else if(Auth::user()->user_type_id==1){
	      	return redirect()->route('admin.main', app()->getLocale());
	      }else if(Auth::user()->user_type_id==3 && Auth::user()->status_id==2){
	      	return redirect()->route('moderator.main', app()->getLocale());
	      } else if(Auth::user()->status_id==3){
	    	return redirect()->route('logout', app()->getLocale());
	      } else if(Auth::user()->status_id==4){
	    	return redirect()->route('logout', app()->getLocale());
	      }
	    }else {
	        return redirect()->route('logout', app()->getLocale());
	    }
	}

	public function logout()
	{
	    Auth::logout();
	    return redirect()->route('home', app()->getLocale());
	}
}
