<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Support\Facades\DB;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User_type;
use App\Models\User;

class UsersController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // $users = DB::select('select id, firstname, surname, secondname, (SELECT name_ru FROM user_types WHERE users.user_type_id = user_types.id) as user_type_name from users where user_type_id = 3 or user_type_id = 4');
        $users = User::where('user_type_id', '=', '3')->orWhere('user_type_id', '=', '4')->paginate(10,['id', 'status_id', 'firstname', 'surname', 'secondname', 'user_type_id']);
        // dd($users);
        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $moderator = User_type::where('id', 3)->first();
        $economist = User_type::where('id', 4)->first();
        // dd($moderator->id);
        return view('admin.users.create', compact('moderator', 'economist'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, $language)
    {
        $request->validate([
            'user_type_id'=>'required',
            'firstname'=>'required',
            'surname'=>'required',
            'secondname' => 'required',
            'img' => 'nullable|image',
            'email'=>'required|email|unique:users',
            'password'=>'required|confirmed',
        ]);

        if ($request->hasFile('img')) {
            $folder = date('Y-m-d');
            $avatar = $request->file('img')->store("images/{$folder}");
        } else{
            $avatar = '';
        };

        $users = User::create([
            'user_type_id' => $request->user_type_id,
            'firstname' => $request->firstname,
            'surname' => $request->surname,
            'secondname' => $request->secondname,
            'img_url' => $avatar,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);
      // dd($sub_categories);
      return redirect()->route('users.index', app()->getLocale());
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($language, $id)
    {
        $moderator = User_type::where('id', 3)->first();
        $economist = User_type::where('id', 4)->first();
        $user = User::find($id);
        return view('admin.users.edit', compact('user', 'moderator', 'economist', 'language'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $language, $id)
    {
        $request->validate([
            'user_type_id'=>'required',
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

        $user = User::find($id);
        // $user->update($request->all());
        $user->update([
            'user_type_id' => $request->user_type_id,
            'firstname' => $request->firstname,
            'surname' => $request->surname,
            'secondname' => $request->secondname,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'img_url' => $avatar,
        ]);

        // dd($user);
        return redirect()->route('users.index', app()->getLocale());
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
    
    public function deleted(Request $request, $language)
    {
        $user = User::find($request->id);
        
        DB::table('users')
        ->where('id', $user->id)
        ->update([
        'status_id' => 3,
        ]);
        return redirect()->route('users.index', app()->getLocale());
    }

    public function active(Request $request, $language)
    {
        $user = User::find($request->id);
        
        DB::table('users')
        ->where('id', $user->id)
        ->update([
        'status_id' => 2,
        ]);
        return redirect()->route('users.index', app()->getLocale());
    }
}
