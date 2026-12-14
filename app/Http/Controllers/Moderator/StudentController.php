<?php

namespace App\Http\Controllers\Moderator;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\User;

class StudentController extends Controller
{
    public function index()
    {
        $podate = Carbon::tomorrow()->format('Y-m-d');
        $sdate = Carbon::now()->subMonths(1)->format('Y-m-d');
        $fio = '';

    	$students = User::where('user_type_id', '=', '6')->whereBetween('created_at', [$sdate, $podate])->paginate(10,['id', 'firstname', 'surname', 'secondname', 'status_id', 'created_at']);
    	// dd($teachers);
    	return view('moderator.student.index', compact('students', 'podate', 'sdate', 'fio'));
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

            $students = User::where('user_type_id', '=', '6')->whereBetween('created_at', [$sdate, $podate])->where('firstname', 'LIKE', '%'.$fio.'%')->paginate(10,['id', 'firstname', 'surname', 'secondname', 'status_id', 'created_at']);

        } else {
            
            $students = User::where('user_type_id', '=', '6')->whereBetween('created_at', [$sdate, $podate])->paginate(10,['id', 'firstname', 'surname', 'secondname', 'status_id', 'created_at']);
        }   
           
        $students->appends(['sdate'=>$sdate],['podate'=>$podate],['fio'=>$fio]);   
        
        return view('moderator.student.index', compact('students', 'podate', 'sdate', 'fio', 'language'));
    }

    public function active(Request $request, $language)
    {
    	$students = User::find($request->student);
    	
    	DB::table('users')
        ->where('id', $students->id)
        ->update([
        'status_id' => 2,
      	]);
        return redirect()->route('moderator.students', app()->getLocale());
    }

    public function blocked(Request $request, $language)
    {
    	$students = User::find($request->student);
    	
    	DB::table('users')
        ->where('id', $students->id)
        ->update([
        'status_id' => 4,
      	]);
        return redirect()->route('moderator.students', app()->getLocale());
    }
}
