<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Response;
use Illuminate\Support\Facades\DB;
use App\Models\Course;
use App\Models\Request as Reques;
use App\Models\User;
use App\Models\Teach_type;
use App\Models\City;
use Illuminate\Support\Facades\Auth;
use App\Support\Collection;
use App\Models\Category;
use App\Models\District;
use Illuminate\Support\Facades\Session;

class AjaxController extends Controller
{
    public function get_search_courses(Request $request)
    {
    	$teach_type = $request->teach_id;
    	$category_id = $request->cate_id;
    	$city_id = $request->city_id;
    	$district_id = $request->district_id;

    	Session::put('search', ['t'=>$teach_type, 'c'=>$category_id, 'ci'=>$city_id, 'd'=>$district_id]);

    	$courses = Course::where('teach_type_id', $teach_type)
		        ->where('category_id', $category_id)
		        ->join('users', 'courses.user_id', '=', 'users.id')
		        ->select('users.id as user_id', 'users.img_url as img_url', 'users.firstname as firstname', 'users.secondname as secondname', 'users.surname as surname', 'courses.img_url as course_img', 'courses.title_ru as title_ru', 'courses.title_uz as title_uz', 'courses.description_ru as description_ru', 'courses.description_uz as description_uz', 'courses.id as course_id')
		        ->where('users.city_id', $city_id)
		        ->where('users.district_id', $district_id)
		        ->where('courses.status_id', '!=', '3')
		        ->limit(12)
		        ->get();
    	
    	return Response::json($courses);
    }

    public function get_search_full()
    {
    	$teach_types = Teach_type::get();
        $categoriess = Category::get();
    	$cities = City::get();
        $districts = District::get();

        $teach_type = Session::get('search')['t'];
        $category_id = Session::get('search')['c'];
        $city_id = Session::get('search')['ci'];
        $district_id = Session::get('search')['d'];

        $courses = Course::where('teach_type_id', $teach_type)
		        ->where('category_id', $category_id)
		        ->join('users', 'courses.user_id', '=', 'users.id')
		        ->select('users.id as user_id', 'users.img_url as img_url', 'users.firstname as firstname', 'users.secondname as secondname', 'users.surname as surname', 'courses.img_url as course_img', 'courses.title_ru as title_ru', 'courses.title_uz as title_uz', 'courses.description_ru as description_ru', 'courses.description_uz as description_uz', 'courses.id as course_id')
		        ->where('users.city_id', $city_id)
		        ->where('users.district_id', $district_id)
		        ->where('courses.status_id', '!=', '3')
		        ->get();
      
    	return view('user.search', compact('teach_types', 'cities', 'categoriess', 'districts', 'courses', 'city_id', 'district_id'));
    }

    public function get_search_district_without_check(Request $request)
    {

        $teach_type = Session::get('search')['t'];
        $category_id = Session::get('search')['c'];

        $courses = Course::where('teach_type_id', $teach_type)
		        ->where('category_id', $category_id)
		        ->join('users', 'courses.user_id', '=', 'users.id')
		        ->select('users.id as user_id', 'users.img_url as img_url', 'users.firstname as firstname', 'users.secondname as secondname', 'users.surname as surname', 'courses.img_url as course_img', 'courses.title_ru as title_ru', 'courses.title_uz as title_uz', 'courses.description_ru as description_ru', 'courses.description_uz as description_uz', 'courses.id as course_id')
		        ->where('users.city_id', $request->city_id)
		        ->where('users.district_id', $request->district_id)
		        ->where('courses.status_id', '!=', '3')
		        ->get();
      
    	return Response::json($courses);
    }

    public function get_search_bynew_without_check(Request $request)
    {

        $teach_type = Session::get('search')['t'];
        $category_id = Session::get('search')['c'];

        $courses = Course::where('teach_type_id', $teach_type)
		        ->where('category_id', $category_id)
		        ->join('users', 'courses.user_id', '=', 'users.id')
		        ->select('users.id as user_id', 'users.img_url as img_url', 'users.firstname as firstname', 'users.secondname as secondname', 'users.surname as surname', 'courses.img_url as course_img', 'courses.title_ru as title_ru', 'courses.title_uz as title_uz', 'courses.description_ru as description_ru', 'courses.description_uz as description_uz', 'courses.id as course_id')
		        ->where('users.city_id', $request->city_id)
		        ->where('users.district_id', $request->district_id)
		        ->where('courses.status_id', '!=', '3')
		        ->orderBy('courses.id', 'asc')
		        ->get();
      
    	return Response::json($courses);
    }

    public function get_search_byrecommend_without_check(Request $request)
    {

        $teach_type = Session::get('search')['t'];
        $category_id = Session::get('search')['c'];

        $courses = Course::where('teach_type_id', $teach_type)
		        ->where('category_id', $category_id)
		        ->join('users', 'courses.user_id', '=', 'users.id')
		        ->select('users.id as user_id', 'users.img_url as img_url', 'users.firstname as firstname', 'users.secondname as secondname', 'users.surname as surname', 'courses.img_url as course_img', 'courses.title_ru as title_ru', 'courses.title_uz as title_uz', 'courses.description_ru as description_ru', 'courses.description_uz as description_uz', 'courses.id as course_id')
		        ->where('users.city_id', $request->city_id)
		        ->where('users.district_id', $request->district_id)
		        ->where('courses.status_id', '=', '5')
		        ->get();
      
    	return Response::json($courses);
    }

    public function get_search_bypopular_without_check(Request $request)
    {

        $teach_type = Session::get('search')['t'];
        $category_id = Session::get('search')['c'];

        $courses = Course::where('teach_type_id', $teach_type)
		        ->where('category_id', $category_id)
		        ->join('users', 'courses.user_id', '=', 'users.id')
		        ->select('users.id as user_id', 'users.img_url as img_url', 'users.firstname as firstname', 'users.secondname as secondname', 'users.surname as surname', 'courses.img_url as course_img', 'courses.title_ru as title_ru', 'courses.title_uz as title_uz', 'courses.description_ru as description_ru', 'courses.description_uz as description_uz', 'courses.id as course_id')
		        ->where('users.city_id', $request->city_id)
		        ->where('users.district_id', $request->district_id)
		        ->where('courses.status_id', '=', '6')
		        ->get();
      
    	return Response::json($courses);
    }

  //   public function get_search_by_new()
  //   {
  //   	$teach_type = Session::get('search')['t'];
  //       $category_id = Session::get('search')['c'];
  //       $city_id = Session::get('search')['ci'];
  //       $district_id = Session::get('search')['d'];

  //       $courses = Course::where('teach_type_id', $teach_type)
		//         ->where('category_id', $category_id)
		//         ->join('users', 'courses.user_id', '=', 'users.id')
		//         ->select('users.id as user_id', 'users.img_url as img_url', 'users.firstname as firstname', 'users.secondname as secondname', 'users.surname as surname', 'courses.img_url as course_img', 'courses.title_ru as title_ru', 'courses.title_uz as title_uz', 'courses.description_ru as description_ru', 'courses.description_uz as description_uz', 'courses.id as course_id')
		//         ->where('users.city_id', $city_id)
		//         ->where('users.district_id', $district_id)
		//         ->where('courses.status_id', '!=', '4')
		//         ->orderBy('courses.id', 'asc')
		//         ->get();

		// return Response::json($courses);
  //   }

  //   public function get_search_by_popular()
  //   {
  //   	$teach_type = Session::get('search')['t'];
  //       $category_id = Session::get('search')['c'];
  //       $city_id = Session::get('search')['ci'];
  //       $district_id = Session::get('search')['d'];

  //       $courses = Course::where('teach_type_id', $teach_type)
		//         ->where('category_id', $category_id)
		//         ->join('users', 'courses.user_id', '=', 'users.id')
		//         ->select('users.id as user_id', 'users.img_url as img_url', 'users.firstname as firstname', 'users.secondname as secondname', 'users.surname as surname', 'courses.img_url as course_img', 'courses.title_ru as title_ru', 'courses.title_uz as title_uz', 'courses.description_ru as description_ru', 'courses.description_uz as description_uz', 'courses.id as course_id')
		//         ->where('users.city_id', $city_id)
		//         ->where('users.district_id', $district_id)
		//         ->where('courses.status_id', '=', '6')
		//         ->get();

		// return Response::json($courses);
  //   }

  //   public function get_search_by_recommend()
  //   {
  //   	$teach_type = Session::get('search')['t'];
  //       $category_id = Session::get('search')['c'];
  //       $city_id = Session::get('search')['ci'];
  //       $district_id = Session::get('search')['d'];

  //       $courses = Course::where('teach_type_id', $teach_type)
		//         ->where('category_id', $category_id)
		//         ->join('users', 'courses.user_id', '=', 'users.id')
		//         ->select('users.id as user_id', 'users.img_url as img_url', 'users.firstname as firstname', 'users.secondname as secondname', 'users.surname as surname', 'courses.img_url as course_img', 'courses.title_ru as title_ru', 'courses.title_uz as title_uz', 'courses.description_ru as description_ru', 'courses.description_uz as description_uz', 'courses.id as course_id')
		//         ->where('users.city_id', $city_id)
		//         ->where('users.district_id', $district_id)
		//         ->where('courses.status_id', '=', '5')
		//         ->get();

		// return Response::json($courses);
  //   }


    public function get_category_teachers(Request $request)
    {
    	$data = $request->id;
    	Session::put('teach_type', $data);

    	$categories = [];
    	for ($i=0; $i < count($data); $i++) { 
    		$category = Category::where('teach_type_id', $data[$i])->get();
    		for ($j=0; $j < count($category); $j++) { 
    			array_push($categories, $category[$j]);
    		}
    	}
    
    	return Response::json($categories);
    }

    public function get_search_results_teach(Request $request)
    {
    	$data = $request->id;

    	$courses = [];
    	for ($i=0; $i < count($data); $i++) { 
    		$course = Course::where('teach_type_id', $data[$i])
    			->join('users', 'courses.user_id', '=', 'users.id')
		        ->select('users.id as user_id', 'users.img_url as img_url', 'users.firstname as firstname', 'users.secondname as secondname', 'users.surname as surname', 'courses.img_url as course_img', 'courses.title_ru as title_ru', 'courses.title_uz as title_uz', 'courses.description_ru as description_ru', 'courses.description_uz as description_uz', 'courses.id as course_id')
		        ->where('users.city_id', $request->city_id)
		        ->where('users.district_id', $request->district_id)
                ->where('courses.status_id', '!=', '3')
    			->get();

    		for ($j=0; $j < count($course); $j++) { 
    			array_push($courses, $course[$j]);
    		}
    	}

    	return Response::json($courses);
    }

    public function get_search_results_with_types(Request $request)
    {
    	$teach_types = Session::get('teach_type');
    	$categories = $request->id;

    	$courses = [];
    	for ($i=0; $i < count($teach_types); $i++) { 
    		$course = Course::where('teach_type_id', $teach_types[$i])
    			->join('users', 'courses.user_id', '=', 'users.id')
		        ->select('users.id as user_id', 'users.img_url as img_url', 'users.firstname as firstname', 'users.secondname as secondname', 'users.surname as surname', 'courses.img_url as course_img', 'courses.title_ru as title_ru', 'courses.title_uz as title_uz', 'courses.description_ru as description_ru', 'courses.description_uz as description_uz', 'courses.id as course_id')
    			->get();
   
    		for ($j=0; $j < count($course); $j++) { 
    			for ($k=0; $k < count($categories); $k++) { 
    				$coursek = $course[$j]->where('category_id', $categories[$k])
    					->join('users', 'courses.user_id', '=', 'users.id')
		        		->select('users.id as user_id', 'users.img_url as img_url', 'users.firstname as firstname', 'users.secondname as secondname', 'users.surname as surname', 'courses.img_url as course_img', 'courses.title_ru as title_ru', 'courses.title_uz as title_uz', 'courses.description_ru as description_ru', 'courses.description_uz as description_uz', 'courses.id as course_id')
		        		->where('users.city_id', $request->city_id)
		        		->where('users.district_id', $request->district_id)
                        ->where('courses.status_id', '!=', '3')
    					->get();
    				array_push($courses, $coursek);
    			}
    		}
    	}
    	$results = [];
    	for ($a=0; $a < count($categories); $a++) { 
    		for ($b=0; $b < count($courses[$a]); $b++) { 
    			array_push($results, $courses[$a][$b]);
    		}
    	}
    	
    	return Response::json($results);
    }

    public function get_search_teach_bynew(Request $request)
    {
    	$data = $request->id;

    	$courses = [];
    	for ($i=0; $i < count($data); $i++) { 
    		$course = Course::where('teach_type_id', $data[$i])
    			->join('users', 'courses.user_id', '=', 'users.id')
		        ->select('users.id as user_id', 'users.img_url as img_url', 'users.firstname as firstname', 'users.secondname as secondname', 'users.surname as surname', 'courses.img_url as course_img', 'courses.title_ru as title_ru', 'courses.title_uz as title_uz', 'courses.description_ru as description_ru', 'courses.description_uz as description_uz', 'courses.id as course_id')
		        ->where('users.city_id', $request->city_id)
		        ->where('users.district_id', $request->district_id)
                ->where('courses.status_id', '!=', '3')
		        ->orderBy('courses.id', 'asc')
    			->get();

    		for ($j=0; $j < count($course); $j++) { 
    			array_push($courses, $course[$j]);
    		}
    	}

    	return Response::json($courses);
    }

    public function get_search_with_types_bynew(Request $request)
    {
    	$teach_types = Session::get('teach_type');
    	$categories = $request->id;

    	$courses = [];
    	for ($i=0; $i < count($teach_types); $i++) { 
    		$course = Course::where('teach_type_id', $teach_types[$i])
    			->join('users', 'courses.user_id', '=', 'users.id')
		        ->select('users.id as user_id', 'users.img_url as img_url', 'users.firstname as firstname', 'users.secondname as secondname', 'users.surname as surname', 'courses.img_url as course_img', 'courses.title_ru as title_ru', 'courses.title_uz as title_uz', 'courses.description_ru as description_ru', 'courses.description_uz as description_uz', 'courses.id as course_id')
    			->get();
   
    		for ($j=0; $j < count($course); $j++) { 
    			for ($k=0; $k < count($categories); $k++) { 
    				$coursek = $course[$j]->where('category_id', $categories[$k])
    					->join('users', 'courses.user_id', '=', 'users.id')
		        		->select('users.id as user_id', 'users.img_url as img_url', 'users.firstname as firstname', 'users.secondname as secondname', 'users.surname as surname', 'courses.img_url as course_img', 'courses.title_ru as title_ru', 'courses.title_uz as title_uz', 'courses.description_ru as description_ru', 'courses.description_uz as description_uz', 'courses.id as course_id')
		        		->where('users.city_id', $request->city_id)
		        		->where('users.district_id', $request->district_id)
                        ->where('courses.status_id', '!=', '3')
		        		->orderBy('courses.id', 'asc')
    					->get();
    				array_push($courses, $coursek);
    			} 
    		}
    	}
    	$results = [];
    	for ($a=0; $a < count($categories); $a++) { 
    		for ($b=0; $b < count($courses[$a]); $b++) { 
    			array_push($results, $courses[$a][$b]);
    		}
    	}
    	
    	return Response::json($results);
    }

    public function get_search_teach_byrecommend(Request $request)
    {
    	$data = $request->id;

    	$courses = [];
    	for ($i=0; $i < count($data); $i++) { 
    		$course = Course::where('teach_type_id', $data[$i])
    			->join('users', 'courses.user_id', '=', 'users.id')
		        ->select('users.id as user_id', 'users.img_url as img_url', 'users.firstname as firstname', 'users.secondname as secondname', 'users.surname as surname', 'courses.img_url as course_img', 'courses.title_ru as title_ru', 'courses.title_uz as title_uz', 'courses.description_ru as description_ru', 'courses.description_uz as description_uz', 'courses.id as course_id')
		        ->where('users.city_id', $request->city_id)
		        ->where('users.district_id', $request->district_id)
		        ->where('courses.status_id', '=', '5')
    			->get();

    		for ($j=0; $j < count($course); $j++) { 
    			array_push($courses, $course[$j]);
    		}
    	}

    	return Response::json($courses);
    }

    public function get_search_with_types_byrecommend(Request $request)
    {
    	$teach_types = Session::get('teach_type');
    	$categories = $request->id;

    	$courses = [];
    	for ($i=0; $i < count($teach_types); $i++) { 
    		$course = Course::where('teach_type_id', $teach_types[$i])
    			->join('users', 'courses.user_id', '=', 'users.id')
		        ->select('users.id as user_id', 'users.img_url as img_url', 'users.firstname as firstname', 'users.secondname as secondname', 'users.surname as surname', 'courses.img_url as course_img', 'courses.title_ru as title_ru', 'courses.title_uz as title_uz', 'courses.description_ru as description_ru', 'courses.description_uz as description_uz', 'courses.id as course_id')
    			->get();
   
    		for ($j=0; $j < count($course); $j++) { 
    			for ($k=0; $k < count($categories); $k++) { 
    				$coursek = $course[$j]->where('category_id', $categories[$k])
    					->join('users', 'courses.user_id', '=', 'users.id')
		        		->select('users.id as user_id', 'users.img_url as img_url', 'users.firstname as firstname', 'users.secondname as secondname', 'users.surname as surname', 'courses.img_url as course_img', 'courses.title_ru as title_ru', 'courses.title_uz as title_uz', 'courses.description_ru as description_ru', 'courses.description_uz as description_uz', 'courses.id as course_id')
		        		->where('users.city_id', $request->city_id)
		        		->where('users.district_id', $request->district_id)
		        		->where('courses.status_id', '=', '5')
    					->get();
    				array_push($courses, $coursek);
    			}
    		}
    	}
    	$results = [];
    	for ($a=0; $a < count($categories); $a++) { 
    		for ($b=0; $b < count($courses[$a]); $b++) { 
    			array_push($results, $courses[$a][$b]);
    		}
    	}
    	
    	return Response::json($results);
    }

    public function get_search_teach_bypopular(Request $request)
    {
    	$data = $request->id;

    	$courses = [];
    	for ($i=0; $i < count($data); $i++) { 
    		$course = Course::where('teach_type_id', $data[$i])
    			->join('users', 'courses.user_id', '=', 'users.id')
		        ->select('users.id as user_id', 'users.img_url as img_url', 'users.firstname as firstname', 'users.secondname as secondname', 'users.surname as surname', 'courses.img_url as course_img', 'courses.title_ru as title_ru', 'courses.title_uz as title_uz', 'courses.description_ru as description_ru', 'courses.description_uz as description_uz', 'courses.id as course_id')
		        ->where('users.city_id', $request->city_id)
		        ->where('users.district_id', $request->district_id)
		        ->where('courses.status_id', '=', '6')
    			->get();

    		for ($j=0; $j < count($course); $j++) { 
    			array_push($courses, $course[$j]);
    		}
    	}

    	return Response::json($courses);
    }

    public function get_search_with_types_bypopular(Request $request)
    {
    	$teach_types = Session::get('teach_type');
    	$categories = $request->id;

    	$courses = [];
    	for ($i=0; $i < count($teach_types); $i++) { 
    		$course = Course::where('teach_type_id', $teach_types[$i])
    			->join('users', 'courses.user_id', '=', 'users.id')
		        ->select('users.id as user_id', 'users.img_url as img_url', 'users.firstname as firstname', 'users.secondname as secondname', 'users.surname as surname', 'courses.img_url as course_img', 'courses.title_ru as title_ru', 'courses.title_uz as title_uz', 'courses.description_ru as description_ru', 'courses.description_uz as description_uz', 'courses.id as course_id')
    			->get();
   
    		for ($j=0; $j < count($course); $j++) { 
    			for ($k=0; $k < count($categories); $k++) { 
    				$coursek = $course[$j]->where('category_id', $categories[$k])
    					->join('users', 'courses.user_id', '=', 'users.id')
		        		->select('users.id as user_id', 'users.img_url as img_url', 'users.firstname as firstname', 'users.secondname as secondname', 'users.surname as surname', 'courses.img_url as course_img', 'courses.title_ru as title_ru', 'courses.title_uz as title_uz', 'courses.description_ru as description_ru', 'courses.description_uz as description_uz', 'courses.id as course_id')
		        		->where('users.city_id', $request->city_id)
		        		->where('users.district_id', $request->district_id)
		        		->where('courses.status_id', '=', '6')
    					->get();
    				array_push($courses, $coursek);
    			}
    		}
    	}
    	$results = [];
    	for ($a=0; $a < count($categories); $a++) { 
    		for ($b=0; $b < count($courses[$a]); $b++) { 
    			array_push($results, $courses[$a][$b]);
    		}
    	}
    	
    	return Response::json($results);
    }

}
