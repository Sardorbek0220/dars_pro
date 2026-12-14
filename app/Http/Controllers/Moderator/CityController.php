<?php

namespace App\Http\Controllers\Moderator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Teach_type;
use App\Models\Status;
use App\Models\City;
use Illuminate\Pagination\Paginator;

class CityController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $cities = City::where('status_id', '!=', 3)->paginate(10);
        return view('moderator.city.index', compact('cities'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $statuses = Status::get();
        return view('moderator.city.create', compact('statuses'));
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
            'name_ru'=>'required',
            'name_uz'=>'required',
            'status_id' => 'required',
        ]);

        $city = City::create([
            'name_ru' => $request->name_ru,
            'name_uz' => $request->name_uz,
            'status_id' => $request->status_id,
        ]);
      // dd($sub_categories);
      return redirect()->route('cities.index', app()->getLocale());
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
        $statuses = Status::get();
        $city = City::find($id);
        return view('moderator.city.edit', compact('city', 'statuses', 'language'));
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
            'name_uz'=>'required',
            'name_ru'=>'required',
            'status_id' => 'required',
        ]);

        $city = City::find($id);
        $city->update($request->all());
        return redirect()->route('cities.index', app()->getLocale());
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
}
