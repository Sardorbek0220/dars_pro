<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Gender;
use App\Models\City;
use App\Models\Request as Reques;
use App\Models\District;
use App\Models\User_detail;
use App\Models\Teach_type;
use App\Models\Course;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function dashboard()
    {
    	return view('student.dashboard.index');
    }

    public function settings($language, $id)
    {
    	$cities = City::get();
        $districts = District::get();
    	$student = User::find($id);
        $genders = Gender::get();
    	return view('student.dashboard.settings', compact('student', 'genders', 'cities', 'districts', 'language'));
    }

    public function settings_store(Request $request, $language, $id)
    {
        $request->validate([
            'firstname'=>'required',
            'surname'=>'required',
            'secondname' => 'required',
            'img_url' => 'nullable|image',
            'email'=>'required',
            'city_id' => 'required',
            'district_id' => 'required',
            'password'=>'required|confirmed',
            'gender' => 'required',
            'tel' => 'required',
            'description' => 'required',
        //     'place' => 'required',
        //     'who' => 'required',
            'facebook' => 'required',
            'telegram' => 'required',
        ]);

        if ($request->hasFile('img_url_new')) {
            $folder = date('Y-m-d');
            $avatar = $request->file('img_url_new')->store("images/{$folder}");
        }else {
            $avatar = $request->img_url_now;
        };
        // dd($request->description);

        
        $user = User::find($id);
        $user->update([
            'firstname' => $request->firstname,
            'surname' => $request->surname,
            'secondname' => $request->secondname,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'img_url' => $avatar,
            'description' => $request->description,
            'tel' => $request->tel,
            'gender_id' => $request->gender,
            'city_id' => $request->city_id,
            'district_id' => $request->district_id,
            // 'place' => $request->place,
            // 'who' => $request->who,
            // 'img2' => $avatar2,
            // 'img3' => $avatar3,
            'facebook' => $request->facebook,
            'telegram' => $request->telegram,
        ]);
        // dd($user);

        return redirect()->route('student.dashboard', app()->getLocale());     
    }

    public function add_credit()
    {
        return view('student.dashboard.add_credit');
    }
    
    public function statement()
    {
        $podate = Carbon::tomorrow()->format('Y-m-d');
        $sdate = Carbon::now()->subMonths(1)->format('Y-m-d');
       // dd($podate);
        // $student_id = auth()->user()->id;

        $requests = Reques::where('user_id', auth()->user()->id)->whereBetween('created_at', [$sdate, $podate])->paginate(10);
       
        return view('student.dashboard.statement', compact('requests', 'podate', 'sdate'));
    }

    public function s_statement(Request $request, $language)
    {
        $student_id = auth()->user()->id;

        if ($request->podate == null) {
            $request->podate = Carbon::now()->format('Y-m-d');
        }

        if ($request->sdate == null) {
            $request->sdate = Carbon::now()->subMonths(1)->format('Y-m-d');
        }

        $sdate = $request->sdate;
        $podate = $request->podate;

        // dd($request->transaction_type);

        if ($request->transaction_type == 2) {
            $requests = Reques::where('status_id', 1)->where('user_id', $student_id)->whereBetween('created_at', [$sdate, $podate])->paginate(10);
        } elseif ($request->transaction_type == 3) {
            $requests = Reques::where('status_id', 2)->where('user_id', $student_id)->whereBetween('created_at', [$sdate, $podate])->paginate(10);
        } else{
            $requests = Reques::where('user_id', $student_id)->whereBetween('created_at', [$sdate, $podate])->paginate(10);
            // dd($requests);
        }      
        
        return view('student.dashboard.statement', compact('requests', 'podate', 'sdate', 'language'));
    }

    public function invoice($language, $id)
    {
        $request = Reques::find($id);
        return view('student.dashboard.invoice', compact('request', 'language'));
    }
}
