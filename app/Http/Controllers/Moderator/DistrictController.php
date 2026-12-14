<?php

namespace App\Http\Controllers\Moderator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Status;
use App\Models\City;
use App\Models\District;

class DistrictController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $districts = District::where('status_id', '!=', 3)->paginate(10);
        return view('moderator.district.index', compact('districts'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $statuses = Status::get();
        $cities = City::get();
        return view('moderator.district.create', compact('cities', 'statuses'));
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
            'city_id' => 'required',
            'name_ru'=>'required',
            'name_uz'=>'required',
            'status_id' => 'required',
        ]);

        $district = District::create([
            'city_id' => $request->city_id,
            'name_ru' => $request->name_ru,
            'name_uz' => $request->name_uz,
            'status_id' => $request->status_id,
        ]);
      // dd($sub_categories);
      return redirect()->route('districts.index', app()->getLocale());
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
        $cities = City::get();
        $district = District::find($id);
        return view('moderator.district.edit', compact('district', 'cities', 'statuses', 'language'));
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
            'city_id' => 'required',
            'name_uz'=>'required',
            'name_ru'=>'required',
            'status_id' => 'required',
        ]);

        $district = District::find($id);
        $district->update($request->all());
        return redirect()->route('districts.index', app()->getLocale());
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
