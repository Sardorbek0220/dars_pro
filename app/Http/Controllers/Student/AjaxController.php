<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Course;
use App\Models\Request as Reques;
use Response;

class AjaxController extends Controller
{
    public function get_own_courses(Request $request)
    {
        // $requests = Reques::where('user_id', auth()->user()->id)->get();
        $own_courses = DB::select('select * from courses limit 3');
	    return Response::json($own_courses);
    }

    public function get_course_student(Request $request)
    {
    	$courses = DB::select('select * from courses limit 7');
	    return Response::json($courses);
    }

// ============================================================================
    public function course_by_cate(Request $request)
    {
        $courses = DB::select('select users.firstname, users.id as user_id, users.secondname, users.surname, courses.title_ru, courses.title_uz, courses.description_ru, courses.description_uz, courses.id from courses inner join users on courses.user_id = users.id where courses.category_id = '.$request->id.' limit 6');
        return Response::json($courses);
    }
}
// ============================================================================

