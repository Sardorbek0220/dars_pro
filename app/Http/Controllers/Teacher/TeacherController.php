<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Gender;
use App\Models\City;
use App\Models\Request as Reques;
use App\Models\District;
use App\Models\User_detail;
use App\Models\Teach_type;
use App\Models\Course;
use App\Models\Card;
use App\Models\Balance;
use App\Models\B_pluse;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon; 
use Illuminate\Support\Facades\Auth;
use App\Support\Collection;
use App\Models\Category;
use App\Models\Sub_category;
class TeacherController extends Controller
{
    
    public function profile()
    {
        $courses = Course::where('user_id', '=', auth()->user()->id)->paginate(3,['id', 'title_ru', 'title_uz', 'img_url', 'description_ru', 'description_uz']);
    	return view('teacher.profile', compact('courses'));
    }

    public function dashboard()
    {
    	return view('teacher.dashboard.index');
    }

    public function settings($language, $id)
    {
        $cities = City::get();
        $districts = District::get();
    	$teacher = User::find($id);
        $genders = Gender::get();
    	return view('teacher.dashboard.settings', compact('teacher', 'genders', 'cities', 'districts', 'language'));
    }

    public function settings_store(Request $request, $language, $id)
    {
        $val = $request->validate([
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
            'place' => 'required',
            'who' => 'required',
            'img1' => 'nullable|image',
            'img2' => 'nullable|image',
            'img3' => 'nullable|image',
            'facebook' => 'required',
            'telegram' => 'required',
        ]);

        // dd($val);
        // dd($request->img_url_now);

        if ($request->hasFile('img_url_new')) {
            $folder = date('Y-m-d');
            $avatar = $request->file('img_url_new')->store("images/{$folder}");
        }else {
            $avatar = $request->img_url_now;
        };

        if ($request->hasFile('img1_new')) {
            $folder = date('Y-m-d');
            $avatar1 = $request->file('img1_new')->store("images/{$folder}");
        }else {
            $avatar1 = $request->img1_now;
        };

        // if ($request->hasFile('img2_new')) {
        //     $folder = date('Y-m-d');
        //     $avatar2 = $request->file('img2_new')->store("images/{$folder}");
        // }else {
        //     $avatar2 = $request->img2_now;
        // };

        // if ($request->hasFile('img3_new')) {
        //     $folder = date('Y-m-d');
        //     $avatar3 = $request->file('img3_new')->store("images/{$folder}");
        // }else {
        //     $avatar3 = $request->img3_now;
        // };

        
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
            'place' => $request->place,
            'who' => $request->who,
            'img1' => $avatar1,
            // 'img2' => $avatar2,
            // 'img3' => $avatar3,
            'facebook' => $request->facebook,
            'telegram' => $request->telegram,
        ]);
        // dd($user);

        return redirect()->route('teacher.dashboard', app()->getLocale());     
    }

    public function add_credit()
    {
        $balance = DB::table('balances')
            ->where('balances.user_id', Auth::id())
            ->first(); 
        return view('teacher.dashboard.add_credit', compact('balance'));
    }

    public function get_sms(Request $request)
    {
        $card = $request->card_number;
        $sum = $request->sum;
        $months = $request->months;
        $years = $request->years;

        $status = 'ok';
        return ($status);
    }

    public function get_cash(Request $request)
    {
        $card = $request->card_number;
        $sum = $request->sum;
        $months = $request->months;
        $years = $request->years;
        $filter_opt = $request->filter_opt;
        $cv_code = $request->cv_code; 

        $balance = DB::table('balances')
            ->where('balances.user_id', Auth::id())
            ->first();

        if ($balance == null) {
            $balance = Balance::create([
            'sum' => $request->sum,
            'user_id' => Auth::id(),
            ]);
        } else {
            $new_sum = $balance->sum + $request->sum;
            $balance->update([
                'sum' => $new_sum,
            ]);
        }

        $b_pluse = B_pluse::create([
            'sum' => $request->sum,
            'balance_id' => $balance->id,
        ]);

        if ($request->filter_opt == true) {
            $card = Card::create([
            'card' => $request->card_number,
            'month' => $request->months,
            'year' => $request->years,
            'user_id' => Auth::id(),
            'status_id' => 2,
            ]);
        }

        $status = 'ok';
        return ($status);
    }

    public function statement()
    {
        $podate = Carbon::tomorrow()->format('Y-m-d');
        $sdate = Carbon::now()->subMonths(1)->format('Y-m-d');

        $teacher_id = auth()->user()->id;
        $courses = Course::where('user_id', $teacher_id)->get();
        $request = Reques::where('status_id', '!=', '3')->whereBetween('created_at', [$sdate, $podate])->get();

        $res = [];
        
        for ($i=0; $i < count($request); $i++) { 

            for ($j=0; $j < count($courses); $j++) { 

                if ($request[$i]['course_id'] == $courses[$j]['id']) {
                    
                    $results = $request[$i];
                    array_push($res, $results);
                } 
            }
        }

        $per_page = 10;
        $result = (new Collection($res))->paginate($per_page);
        
        // dd($result);

        if(count($result)){
            $requests = $result;
        }else{
            $requests = [];            
        }

        return view('teacher.dashboard.statement', compact('requests', 'sdate', 'podate'));
    }

    public function s_statement(Request $request, $language)
    {
        if ($request->podate == null) {
            $request->podate = Carbon::now()->format('Y-m-d');
        }

        if ($request->sdate == null) {
            $request->sdate = Carbon::now()->subMonths(1)->format('Y-m-d');
        }

        $sdate = $request->sdate;
        $podate = $request->podate;

        $teacher_id = auth()->user()->id;
        $courses = Course::where('user_id', $teacher_id)->get();

        if ($request->transaction_type == 2) {
            $request = Reques::where('status_id', 1)->whereBetween('created_at', [$sdate, $podate])->paginate(10);
        } elseif ($request->transaction_type == 3) {
            $request = Reques::where('status_id', 2)->whereBetween('created_at', [$sdate, $podate])->paginate(10);
        } else{
            $request = Reques::where('status_id', '!=', '3')->whereBetween('created_at', [$sdate, $podate])->get();
        }     

        $res = [];
        
        for ($i=0; $i < count($request); $i++) { 

            for ($j=0; $j < count($courses); $j++) { 

                if ($request[$i]['course_id'] == $courses[$j]['id']) {
                    
                    $results = $request[$i];
                    array_push($res, $results);
                } 
            }
        }

        $per_page = 10;
        $result = (new Collection($res))->paginate($per_page);
        
        // dd($result);

        if(count($result)){
            $requests = $result;
        }else{
            $requests = [];            
        }

        return view('teacher.dashboard.statement', compact('requests', 'sdate', 'podate', 'language'));
    }

    public function new_course()
    {
        $teach_types = Teach_type::get();
        return view('teacher.dashboard.new_course', compact('teach_types'));
    }

    public function new_course_store(Request $request, $language)
    {
        // dd(auth()->user()->id);

        $request->validate([
            'title_ru' => 'required',
            'title_uz' => 'required',
            'teach_type_id' => 'required',
            'category_id' => 'required',
            'sub_category_id' => 'required',
            'description_ru'=>'required',
            'description_uz'=>'required',
            'img_url' => 'nullable|image',
            'states' => 'required',
            'states2' => 'required',
            'tags' => 'required',
        ]);

        if ($request->hasFile('img_url')) {
            $folder = date('Y-m-d');
            $avatar = $request->file('img_url')->store("images/{$folder}");
        } else{
            $avatar = '';
        };

        $week_days = $request->states;
        $per_days = implode(',', $week_days);

        $hours = $request->states2;
        $per_hours = implode(',', $hours);

        if($request->athome != null){
            $athome = 1;
        }else{
            $athome = 0;
        }

        if($request->online != null){
            $online = 1;
        }else{
            $online = 0;
        }



        $course = Course::create([
            'title_ru' => $request->title_ru,
            'title_uz' => $request->title_uz,
            'teach_type_id' => $request->teach_type_id,
            'category_id' => $request->category_id,
            'sub_category_id' => $request->sub_category_id,
            'description_ru' => $request->description_ru,
            'description_uz' => $request->description_uz,
            'img_url' => $avatar,
            'days' => $per_days,
            'hours' => $per_hours,
            'tags' => $request->tags,
            'athome' => $athome,
            'online' => $online,
            'user_id' => auth()->user()->id,
            'status_id' => 2,
        ]);
      // dd($course);
      return redirect()->route('teacher.course_index', app()->getLocale());
    }

    public function course_edit($language, $id)
    {
        $course = Course::find($id);
        $week_days = $course->days;
        $days = explode(',', $week_days);
        $hourss = $course->hours;
        $hours = explode(',', $hourss);
        $athome = $course->athome;
        $online = $course->online;
        $tags = $course->tags;
        // dd($tags);
        
        // dd($online);
        // dd($hours);
        $teach_types = Teach_type::get();
        $categories = Category::get();
        $sub_categories = Sub_category::get();
        return view('teacher.dashboard.course_edit', compact('course', 'teach_types', 'categories', 'sub_categories', 'days', 'hours', 'athome', 'online', 'tags', 'language'));
    }

    public function course_store(Request $request, $language, $id)
    {
        $request->validate([
            'title_ru' => 'required',
            'title_uz' => 'required',
            'teach_type_id' => 'required',
            'category_id' => 'required',
            'sub_category_id' => 'required',
            'description_ru'=>'required',
            'description_uz'=>'required',
            'img_url' => 'nullable|image',
            'states' => 'required',
            'states2' => 'required',
            'tags' => 'required',
        ]);

        if ($request->img_url) {
            $folder = date('Y-m-d');
            $avatar = $request->file('img_url')->store("images/{$folder}");
        } else{
            $avatar = $request->img_now;
        };

        $week_days = $request->states;
        $per_days = implode(',', $week_days);

        $hours = $request->states2;
        $per_hours = implode(',', $hours);

        if($request->athome != null){
            $athome = 1;
        }else{
            $athome = 0;
        }

        if($request->online != null){
            $online = 1;
        }else{
            $online = 0;
        }

        $course = Course::find($id);

        $course->update([
            'title_ru' => $request->title_ru,
            'title_uz' => $request->title_uz,
            'teach_type_id' => $request->teach_type_id,
            'category_id' => $request->category_id,
            'sub_category_id' => $request->sub_category_id,
            'description_ru' => $request->description_ru,
            'description_uz' => $request->description_uz,
            'img_url' => $avatar,
            'days' => $per_days,
            'hours' => $per_hours,
            'tags' => $request->tags,
            'athome' => $athome,
            'online' => $online,
            'user_id' => auth()->user()->id,
            'status_id' => 2,
        ]);
      // dd($course);
      return redirect()->route('teacher.course_index', app()->getLocale());
    }

    public function course_index()
    {
        $courses = Course::where('user_id', '=', auth()->user()->id)->paginate(6,['id', 'title_ru', 'title_uz', 'img_url', 'category_id']);
        return view('teacher.dashboard.course_index', compact('courses'));
    }

    public function invoice($language, $id)
    {
        $request = Reques::find($id);
        return view('teacher.dashboard.invoice', compact('request', 'language'));
    }
// ====================================================
    public function active_req($language, $id)
    {
        $request = Reques::find($id);
        
        DB::table('requests')
        ->where('id', $id)
        ->update([
        'status_id' => 2,
        ]);
        return redirect()->route('teacher.statement', app()->getLocale());
    }

    public function blocked_req($language, $id)
    {
        $request = Reques::find($id);
        
        DB::table('requests')
        ->where('id', $id)
        ->update([
        'status_id' => 4,
        ]);
        return redirect()->route('teacher.statement', app()->getLocale());
    }
// ====================================================

}
