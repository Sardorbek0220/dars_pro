<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Change;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use App\Mail\ChangeMail;
use Illuminate\Support\Facades\Hash;

class MailController extends Controller
{
	public function recover()
	{
		return view('user.recover');
	}

    public function sendEmail(Request $request, $language)
    {
    	$details = mt_rand(100000,999999);

	    session(["random"=>$details]);
	    session(["email"=>$request->vost]);
    	
    	Mail::to($request->vost)->send(new ChangeMail($details));
 		
    	return view('user.email', compact('language'));
    }

    public function checkRandom(Request $request, $language)
    {
    	$random = session("random");
    	$email = session("email");
    	$nowrandom = $request->random;
    	if ($random == $nowrandom) {

			$user = User::where('email', $email)->get();
			$id = $user[0]['id'];

    		$userr = User::find($id);

	    	$userr->update([
	            'password' => bcrypt($request->password),
	        ]);

    		Change::create([
		      'email' => $email,
		      'random' => $random,
		      'password' => bcrypt($request->password),
		    ]);


		   if(Auth::attempt([
		      'email'=>$email,
		      'password'=>$request->password,
		    ])) {
		      if(Auth::user()->user_type_id==2){
		        return redirect()->route('home', app()->getLocale());
		      }else if(Auth::user()->user_type_id==5 && Auth::user()->status_id==2){
		      	return redirect()->route('home', app()->getLocale());
		      }else if(Auth::user()->user_type_id==6){
		      	return redirect()->route('home', app()->getLocale());
		      }else if(Auth::user()->user_type_id==4 && Auth::user()->status_id==2){
		      	return redirect()->route('economist.main', app()->getLocale());
		      }else if(Auth::user()->user_type_id==1){
		      	return redirect()->route('admin.main', app()->getLocale());
		      }else if(Auth::user()->user_type_id==3 && Auth::user()->status_id==2){
		      	return redirect()->route('moderator.main', app()->getLocale());
		      } else if(Auth::user()->status_id==3){
		    	return redirect()->route('logout', app()->getLocale());
		      } else if(Auth::user()->status_id==4){
		    	return redirect()->route('logout', app()->getLocale());
		      }
		    }
    	}else{
    		return redirect()->route('logout', app()->getLocale());
    	}
    	
    }
}
