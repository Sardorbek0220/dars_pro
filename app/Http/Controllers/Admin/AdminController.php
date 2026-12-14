<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\Course;

class AdminController extends Controller
{
    public function index()
    {
        $count_t = count(User::where('user_type_id', 5)->get());
        $count_s = count(User::where('user_type_id', 6)->get());
        $count_f = count(User::get());
        $count_c = count(Course::get());
    	return view('admin.main', compact('count_t', 'count_s', 'count_f', 'count_c'));
    }

    public function profile($language, $id)
    {
    	$user = User::find($id);
    	return view('admin.profile', compact('user', 'language'));
    }

    public function profile_save(Request $request, $language, $id)
    {
        $user = User::find(Auth::id());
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
	      'email'=>$user->email,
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
	        return redirect()->route('admin.main', app()->getLocale());
	    } else{
	    	return redirect()->route('admin.profile', ['language'=>app()->getLocale(), 'user'=>auth()->user()->id]);
	    }        
    }
}
