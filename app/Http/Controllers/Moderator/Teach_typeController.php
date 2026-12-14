<?php

namespace App\Http\Controllers\Moderator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Teach_type;
use App\Models\Status;

class Teach_typeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $teach_types = Teach_type::where('status_id', '!=', 3)->paginate(10);
        return view('moderator.teach_type.index', compact('teach_types'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $statuses = Status::get();
        return view('moderator.teach_type.create', compact('statuses'));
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

        $teach_types = Teach_type::create([
            'name_ru' => $request->name_ru,
            'name_uz' => $request->name_uz,
            'status_id' => $request->status_id,
        ]);
      // dd($sub_categories);
      return redirect()->route('teach_types.index', app()->getLocale());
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
        $teach_type = Teach_type::find($id);
        $statuses = Status::get();
        return view('moderator.teach_type.edit', compact('teach_type', 'statuses', 'language'));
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

        $teach_type = Teach_type::find($id);
        $teach_type->update($request->all());
        return redirect()->route('teach_types.index', app()->getLocale());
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
