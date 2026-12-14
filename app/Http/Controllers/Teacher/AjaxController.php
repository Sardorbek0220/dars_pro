<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Response;

class AjaxController extends Controller
{
    public function get_profile(Request $request)
    {
    	$courses = DB::select('select * from courses where courses.user_id = '.$request->id);
	    return Response::json($courses);
    }

    public function get_course_2(Request $request)
    {
    	$courses = DB::select('select * from courses where courses.user_id = '.$request->id.' limit 3');
	    return Response::json($courses);
    }

    public function get_district(Request $request)
    {
        $districts = DB::select('select * from districts where districts.city_id = '.$request->id);
        return Response::json($districts);
    }
}
