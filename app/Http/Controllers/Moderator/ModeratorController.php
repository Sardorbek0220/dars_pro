<?php

namespace App\Http\Controllers\Moderator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\Course;

class ModeratorController extends Controller
{
    public function index()
    {
        $count_t = count(User::where('user_type_id', 5)->get());
        $count_s = count(User::where('user_type_id', 6)->get());
        $count_f = count(User::get());
        $count_c = count(Course::get());
    	return view('moderator.main', compact('count_t', 'count_s', 'count_f', 'count_c'));
    }

    public function profile($language, $id)
    {
    	$user = User::find($id);
    	return view('moderator.profile', compact('user', 'language'));
    }

    public function profile_save(Request $request, $language, $id)
    {
    	$request->validate([
            'firstname'=>'required',
            'surname'=>'required',
            'secondname' => 'required',
            'img' => 'nullable|image',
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
            // dd($user);
	        return redirect()->route('moderator.main', app()->getLocale());
	    } else{
            // dd('sdddxd');
	    	return redirect()->route('moderator.profile', ['language'=>app()->getLocale(), 'user'=>auth()->user()->id]);
	    }        
    }
}
