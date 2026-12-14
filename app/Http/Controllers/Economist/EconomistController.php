<?php

namespace App\Http\Controllers\Economist;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Course;
use App\Models\Balance;
use App\Models\B_pluse;
use App\Models\B_minus;
use App\Models\Price;
use Illuminate\Support\Facades\Auth;
use App\Models\Category;
use App\Models\Sub_category;

class EconomistController extends Controller
{
    public function index()
    {
        $count_t = count(User::where('user_type_id', 5)->get());
        $count_s = count(User::where('user_type_id', 6)->get());
        $count_f = count(User::get());
        $count_c = count(Course::get());
        return view('economist.main', compact('count_t', 'count_s', 'count_f', 'count_c'));
    }

    public function profile($language, $id)
    {
        $user = User::find($id);
        return view('economist.profile', compact('user', 'language'));
    }

    public function profile_save(Request $request, $language, $id)
    {
        $request->validate([
            'firstname'=>'required',
            'surname'=>'required',
            'secondname' => 'required',
            'img_url' => 'nullable|image',
            'email'=>'required',
            'password'=>'required|confirmed',
        ]);

        if ($request->hasFile('img')) {
            $folder = date('Y-m-d');
            $avatar = $request->file('img')->store("images/{$folder}");
        }else{
            $avatar = $request->img_now;
        };

        if(Auth::attempt([
            'email'=>auth()->user()->email,
            'password'=>$request->password_now,
        ])) {
            $user = User::find($id);
            $user->update([
                'firstname' => $request->firstname,
                'surname' => $request->surname,
                'secondname' => $request->secondname,
                'email' => $request->email,
                'password' => bcrypt($request->password),
                'img_url' => $avatar,
            ]);
            return redirect()->route('economist.main', app()->getLocale());
        } else{
            return redirect()->route('economist.profile', ['language'=>app()->getLocale(), 'user'=>auth()->user()->id]);
        }        
    }

    public function b_pluses_t()
    {
        $podate = Carbon::now()->format('Y-m-d');
        $sdate = Carbon::now()->subMonths(1)->format('Y-m-d');
        $fio = '';

        $users = DB::table('users')
            ->where('users.user_type_id', 5)
            ->join('balances', 'users.id', '=', 'balances.user_id')
            ->join('b_pluses', 'balances.id', '=', 'b_pluses.balance_id')
            ->whereBetween('b_pluses.created_at', [$sdate, $podate])
            ->select('users.id', 'users.firstname', 'users.surname', 'users.secondname', 'balances.sum as summa', 'b_pluses.sum', 'b_pluses.created_at')
            ->distinct()->paginate(10);
        return view('economist.b_pluses.teachers', compact('users', 'sdate', 'podate', 'fio'));
    }

    public function b_pluses_s()
    {
        $podate = Carbon::now()->format('Y-m-d');
        $sdate = Carbon::now()->subMonths(1)->format('Y-m-d');
        $fio = '';

        $users = DB::table('users')
            ->where('users.user_type_id', 6)
            ->join('balances', 'users.id', '=', 'balances.user_id')
            ->join('b_pluses', 'balances.id', '=', 'b_pluses.balance_id')
            ->whereBetween('b_pluses.created_at', [$sdate, $podate])
            ->select('users.id', 'users.firstname', 'users.surname', 'users.secondname', 'balances.sum as summa', 'b_pluses.sum', 'b_pluses.created_at')
            ->distinct()->paginate(10);
        return view('economist.b_pluses.students', compact('users', 'sdate', 'podate', 'fio'));
    }

    public function s_b_pluses_t(Request $request, $language)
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
            $users = DB::table('users')
            ->where('users.user_type_id', 5)
            ->join('balances', 'users.id', '=', 'balances.user_id')
            ->join('b_pluses', 'balances.id', '=', 'b_pluses.balance_id')
            ->whereBetween('b_pluses.created_at', [$sdate, $podate])
            ->where('users.firstname', 'LIKE', '%'.$fio.'%')
            ->select('users.id', 'users.firstname', 'users.surname', 'users.secondname', 'balances.sum as summa', 'b_pluses.sum', 'b_pluses.created_at')
            ->distinct()->paginate(10);
        } else {
            $users = DB::table('users')
            ->where('users.user_type_id', 5)
            ->join('balances', 'users.id', '=', 'balances.user_id')
            ->join('b_pluses', 'balances.id', '=', 'b_pluses.balance_id')
            ->whereBetween('b_pluses.created_at', [$sdate, $podate])
            ->select('users.id', 'users.firstname', 'users.surname', 'users.secondname', 'balances.sum as summa', 'b_pluses.sum', 'b_pluses.created_at')
            ->distinct()->paginate(10);
        }        
        
        return view('economist.b_pluses.teachers', compact('users', 'sdate', 'podate', 'fio', 'language'));
    }

    public function s_b_pluses_s(Request $request, $language)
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
            $users = DB::table('users')
            ->where('users.user_type_id', 6)
            ->join('balances', 'users.id', '=', 'balances.user_id')
            ->join('b_pluses', 'balances.id', '=', 'b_pluses.balance_id')
            ->whereBetween('b_pluses.created_at', [$sdate, $podate])
            ->where('users.firstname', 'LIKE', '%'.$fio.'%')
            ->select('users.id', 'users.firstname', 'users.surname', 'users.secondname', 'balances.sum as summa', 'b_pluses.sum', 'b_pluses.created_at')
            ->distinct()->paginate(10);
        } else {
            $users = DB::table('users')
            ->where('users.user_type_id', 6)
            ->join('balances', 'users.id', '=', 'balances.user_id')
            ->join('b_pluses', 'balances.id', '=', 'b_pluses.balance_id')
            ->whereBetween('b_pluses.created_at', [$sdate, $podate])
            ->select('users.id', 'users.firstname', 'users.surname', 'users.secondname', 'balances.sum as summa', 'b_pluses.sum', 'b_pluses.created_at')
            ->distinct()->paginate(10);
        }        
        
        return view('economist.b_pluses.students', compact('users', 'sdate', 'podate', 'fio', 'language'));
    }

    public function b_minuses_t()
    {
        $podate = Carbon::now()->format('Y-m-d');
        $sdate = Carbon::now()->subMonths(1)->format('Y-m-d');
        $fio = '';

        $users = DB::table('users')
            ->where('users.user_type_id', 5)
            ->join('balances', 'users.id', '=', 'balances.user_id')
            ->join('b_minuses', 'balances.id', '=', 'b_minuses.balance_id')
            ->join('courses', 'b_minuses.course_id', '=', 'courses.id')
            ->whereBetween('b_minuses.created_at', [$sdate, $podate])
            ->select('users.id', 'users.firstname', 'users.surname', 'users.secondname', 'balances.sum as summa', 'b_minuses.sum', 'courses.id as course_id', 'b_minuses.created_at', 'courses.title_ru')
            ->distinct()->paginate(10);
        return view('economist.b_minuses.teachers', compact('users', 'sdate', 'podate', 'fio'));
    }

    public function b_minuses_s()
    {
        $podate = Carbon::now()->format('Y-m-d');
        $sdate = Carbon::now()->subMonths(1)->format('Y-m-d');
        $fio = '';

        $users = DB::table('users')
            ->where('users.user_type_id', 6)
            ->join('balances', 'users.id', '=', 'balances.user_id')
            ->join('b_minuses', 'balances.id', '=', 'b_minuses.balance_id')
            ->join('courses', 'b_minuses.course_id', '=', 'courses.id')
            ->whereBetween('b_minuses.created_at', [$sdate, $podate])
            ->select('users.id', 'users.firstname', 'users.surname', 'users.secondname', 'balances.sum as summa', 'b_minuses.sum', 'courses.id as course_id', 'b_minuses.created_at', 'courses.title_ru')
            ->distinct()->paginate(10);
        return view('economist.b_minuses.students', compact('users', 'sdate', 'podate', 'fio'));
    }

    public function s_b_minuses_t(Request $request, $language)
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

            $users = DB::table('users')
            ->where('users.user_type_id', 5)
            ->join('balances', 'users.id', '=', 'balances.user_id')
            ->join('b_minuses', 'balances.id', '=', 'b_minuses.balance_id')
            ->join('courses', 'b_minuses.course_id', '=', 'courses.id')
            ->whereBetween('b_minuses.created_at', [$sdate, $podate])
            ->where('users.firstname', 'LIKE', '%'.$fio.'%')
            ->select('users.id', 'users.firstname', 'users.surname', 'users.secondname', 'balances.sum as summa', 'b_minuses.sum', 'courses.id as course_id', 'b_minuses.created_at', 'courses.title_ru')
            ->distinct()->paginate(10);

        } else {
            $users = DB::table('users')
            ->where('users.user_type_id', 5)
            ->join('balances', 'users.id', '=', 'balances.user_id')
            ->join('b_minuses', 'balances.id', '=', 'b_minuses.balance_id')
            ->join('courses', 'b_minuses.course_id', '=', 'courses.id')
            ->whereBetween('b_minuses.created_at', [$sdate, $podate])
            ->select('users.id', 'users.firstname', 'users.surname', 'users.secondname', 'balances.sum as summa', 'b_minuses.sum', 'courses.id as course_id', 'b_minuses.created_at', 'courses.title_ru')
            ->distinct()->paginate(10);
        }        
        
        return view('economist.b_minuses.teachers', compact('users', 'sdate', 'podate', 'fio', 'language'));
    }

    public function s_b_minuses_s(Request $request, $language)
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

            $users = DB::table('users')
            ->where('users.user_type_id', 6)
            ->join('balances', 'users.id', '=', 'balances.user_id')
            ->join('b_minuses', 'balances.id', '=', 'b_minuses.balance_id')
            ->join('courses', 'b_minuses.course_id', '=', 'courses.id')
            ->whereBetween('b_minuses.created_at', [$sdate, $podate])
            ->where('users.firstname', 'LIKE', '%'.$fio.'%')
            ->select('users.id', 'users.firstname', 'users.surname', 'users.secondname', 'balances.sum as summa', 'b_minuses.sum', 'courses.id as course_id', 'b_minuses.created_at', 'courses.title_ru')
            ->distinct()->paginate(10);

        } else {
            $users = DB::table('users')
            ->where('users.user_type_id', 6)
            ->join('balances', 'users.id', '=', 'balances.user_id')
            ->join('b_minuses', 'balances.id', '=', 'b_minuses.balance_id')
            ->join('courses', 'b_minuses.course_id', '=', 'courses.id')
            ->whereBetween('b_minuses.created_at', [$sdate, $podate])
            ->select('users.id', 'users.firstname', 'users.surname', 'users.secondname', 'balances.sum as summa', 'b_minuses.sum', 'courses.id as course_id', 'b_minuses.created_at', 'courses.title_ru')
            ->distinct()->paginate(10);
        }       
        
        return view('economist.b_minuses.students', compact('users', 'sdate', 'podate', 'fio', 'language'));
    }

    public function list_price()
    {
        $user_t = DB::table('prices')
            ->where('prices.user_type_id', 5)
            ->join('user_types', 'prices.user_type_id', '=', 'user_types.id')
            ->select('prices.id', 'prices.price','user_types.name_ru')
            ->latest('prices.created_at')->first();

        $user_s = DB::table('prices')
            ->where('prices.user_type_id', 6)
            ->join('user_types', 'prices.user_type_id', '=', 'user_types.id')
            ->select('prices.id', 'prices.price','user_types.name_ru')
            ->latest('prices.created_at')->first();

        return view('economist.prices.index', compact('user_t', 'user_s'));
    }

    public function edit_price_t()
    {
        $user_t = DB::table('prices')
            ->where('prices.user_type_id', 5)
            ->join('user_types', 'prices.user_type_id', '=', 'user_types.id')
            ->select('prices.id', 'prices.price','user_types.name_ru')
            ->latest('prices.created_at')->first();

        $categories = Category::get();

        return view('economist.prices.edit_price_t', compact('user_t', 'categories'));
    }

    public function edit_price_s()
    {
        $user_s = DB::table('prices')
            ->where('prices.user_type_id', 6)
            ->join('user_types', 'prices.user_type_id', '=', 'user_types.id')
            ->select('prices.id', 'prices.price','user_types.name_ru')
            ->latest('prices.created_at')->first();

        $categories = Category::get();

        return view('economist.prices.edit_price_s', compact('user_s', 'categories'));
    }

    public function s_price_t(Request $request, $language)
    {
        $category = $request->all_sub;

        if (!$category) {
            $n_p_t = Price::create([
                'user_id' => Auth::id(),
                'price' => $request->price,
                'user_type_id' => 5,
                'category_id' => $request->category_id,
                'sub_category_id' => $request->sub_category_id
            ]);
        }else{
            $n_p_t = Price::create([
                'user_id' => Auth::id(),
                'price' => $request->price,
                'user_type_id' => 5,
                'category_id' => $request->category_id,
                'sub_category_id' => 0
            ]);
        }
        
        
        $user_t = DB::table('prices')
            ->where('prices.user_type_id', 5)
            ->join('user_types', 'prices.user_type_id', '=', 'user_types.id')
            ->select('prices.id', 'prices.price','user_types.name_ru')
            ->latest('prices.created_at')->first();

        $user_s = DB::table('prices')
            ->where('prices.user_type_id', 6)
            ->join('user_types', 'prices.user_type_id', '=', 'user_types.id')
            ->select('prices.id', 'prices.price','user_types.name_ru')
            ->latest('prices.created_at')->first();

        return view('economist.prices.index', compact('user_t', 'user_s', 'language'));
    }

    public function s_price_s(Request $request, $language)
    {
        $category = $request->all_sub;
        
        if (!$category) {
            $n_p_s = Price::create([
                'user_id' => Auth::id(),
                'price' => $request->price,
                'user_type_id' => 6,
                'category_id' => $request->category_id,
                'sub_category_id' => $request->sub_category_id
            ]);
        }else{
            $n_p_s = Price::create([
                'user_id' => Auth::id(),
                'price' => $request->price,
                'user_type_id' => 6,
                'category_id' => $request->category_id,
                'sub_category_id' => 0
            ]);
        }

        $user_t = DB::table('prices')
            ->where('prices.user_type_id', 5)
            ->join('user_types', 'prices.user_type_id', '=', 'user_types.id')
            ->select('prices.id', 'prices.price','user_types.name_ru')
            ->latest('prices.created_at')->first();

        $user_s = DB::table('prices')
            ->where('prices.user_type_id', 6)
            ->join('user_types', 'prices.user_type_id', '=', 'user_types.id')
            ->select('prices.id', 'prices.price','user_types.name_ru')
            ->latest('prices.created_at')->first();

        return view('economist.prices.index', compact('user_t', 'user_s', 'language'));
    }

}