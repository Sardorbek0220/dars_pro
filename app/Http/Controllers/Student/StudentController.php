<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Request as Reques;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    public function profile()
    {
        $count_c = count(Reques::where('user_id', auth()->user()->id)->get());
    	$courses = Course::where('status_id', '=', '2')->paginate(3,['id', 'title_ru', 'title_uz', 'img_url', 'description_ru', 'description_uz']);
    	return view('student.profile', compact('courses', 'count_c'));
    }

    public function student_courses($id)
    {
    	$course = Course::find($id);
    	$tags = $course->tags;
    	$tag = explode(" ", $tags);
    	$user_id = $course->user_id;
    	$courses = Course::where('status_id', '=', '2')->orWhere('user_id', '=', $user_id)->paginate(6,['id', 'title_ru', 'img_url', 'description_ru']);
    	
    	// dd($courses);
    	
    	// $courses = Course::where('status_id', '=', '2')->orWhere('user_id', '=', $user_id)->paginate(6,['id', 'title_ru', 'img_url', 'description_ru']);
    	// dd($courses);
    	return view('student.get_course', compact('course', 'tag', 'courses'));
    }

    public function order_course(Request $request, $language, $id)
    {
    	$requests = Reques::create([
            'course_id' => $id,
            'user_id' => auth()->user()->id,
            'status_id' => 1,
        ]);
      // dd($requests);
      return redirect()->route('student.profile', app()->getLocale());
	         
    }

}
