<?php

namespace App\Http\Controllers\Moderator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Teach_type;
use App\Models\Status;
use App\Models\Category;
use App\Models\Sub_category;

class Sub_categoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $sub_categories = Sub_category::where('status_id', '!=', 3)->paginate(10);
        return view('moderator.sub_category.index', compact('sub_categories'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $statuses = Status::get();
        $teach_types = Teach_type::get();
        return view('moderator.sub_category.create', compact('teach_types', 'statuses'));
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
            'teach_type_id' => 'required',
            'category_id' => 'required',
            'name_ru'=>'required',
            'name_uz'=>'required',
            'status_id' => 'required',
        ]);

        $sub_category = Sub_category::create([
            'teach_type_id' => $request->teach_type_id,
            'category_id' => $request->category_id,
            'name_ru' => $request->name_ru,
            'name_uz' => $request->name_uz,
            'status_id' => $request->status_id,
        ]);
      // dd($sub_categories);
      return redirect()->route('sub_categories.index', app()->getLocale());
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
        $sub_category = Sub_category::find($id);
        $categories = Category::get();
        $statuses = Status::get();
        $teach_types = Teach_type::get();
        return view('moderator.sub_category.edit', compact('sub_category', 'categories', 'statuses', 'teach_types', 'language'));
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
            'category_id' => 'required',
            'teach_type_id' => 'required',
            'name_uz'=>'required',
            'name_ru'=>'required',
            'status_id' => 'required',
        ]);

        $sub_category = Sub_category::find($id);
        $sub_category->update($request->all());
        return redirect()->route('sub_categories.index', app()->getLocale());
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
