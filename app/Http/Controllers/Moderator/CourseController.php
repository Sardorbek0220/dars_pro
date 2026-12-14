<?php

namespace App\Http\Controllers\Moderator;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\Course;

class CourseController extends Controller
{
    public function index()
    {
        $podate = Carbon::tomorrow()->format('Y-m-d');
        $sdate = Carbon::now()->subMonths(1)->format('Y-m-d');
        $fio = '';

    	$courses = Course::where('status_id', '!=', '3')->whereBetween('created_at', [$sdate, $podate])->paginate(10,['id', 'user_id', 'title_ru', 'title_uz', 'category_id', 'status_id', 'created_at']);
    	return view('moderator.course.index', compact('courses', 'podate', 'sdate', 'fio'));
    }

    public function s_index(Request $request, $language)
    {
        if ($request->podate == null) {
            $request->podate = Carbon::now()->format('Y-m-d');
        }

        if ($request->sdate == null) {
            $request->sdate = Carbon::now()->subMonths(1)->format('Y-m-d');
        }

        $sdate = $request->sdate;
        $podate = $request->podate;
        $fio = '';

        if ($request->fio != null) {
            $fio = $request->fio;

            $courses = Course::where('status_id', '!=', '3')->whereBetween('created_at', [$sdate, $podate])->where('for_search', 'LIKE', '%'.$fio.'%')->paginate(10,['id', 'user_id', 'title_ru', 'category_id', 'status_id', 'created_at']);

        } else {
            
            $courses = Course::where('status_id', '!=', '3')->whereBetween('created_at', [$sdate, $podate])->paginate(10,['id', 'user_id', 'title_ru', 'category_id', 'status_id', 'created_at']);
        } 

        $courses->appends(['sdate'=>$sdate],['podate'=>$podate],['fio'=>$fio]);       
        
        return view('moderator.course.index', compact('courses', 'podate', 'sdate', 'fio', 'language'));
    }

    public function active(Request $request, $language)
    {
    	$courses = Course::find($request->course);
    	
    	DB::table('courses')
        ->where('id', $courses->id)
        ->update([
        'status_id' => 2,
      	]);
        return redirect()->route('moderator.courses', app()->getLocale());
    }

    public function blocked(Request $request, $language)
    {
    	$courses = Course::find($request->course);
    	
    	DB::table('courses')
        ->where('id', $courses->id)
        ->update([
        'status_id' => 3,
      	]);
        return redirect()->route('moderator.courses', app()->getLocale());
    }

    public function recommended(Request $request, $language)
    {
        $courses = Course::find($request->course);
        
        DB::table('courses')
        ->where('id', $courses->id)
        ->update([
        'status_id' => 5,
        ]);
        return redirect()->route('moderator.courses', app()->getLocale());
    }

    public function popular(Request $request, $language)
    {
        $courses = Course::find($request->course);
        
        DB::table('courses')
        ->where('id', $courses->id)
        ->update([
        'status_id' => 6,
        ]);
        return redirect()->route('moderator.courses', app()->getLocale());
    }
}
