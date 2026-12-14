<?php

namespace App\Http\Controllers\Moderator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Teach_type;
use App\Models\Status;
use App\Models\Category;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $categories = Category::where('status_id', '!=', 3)->paginate(10);
        return view('moderator.category.index', compact('categories'));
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
        return view('moderator.category.create', compact('statuses', 'teach_types'));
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
            'name_ru'=>'required',
            'name_uz'=>'required',
            'status_id' => 'required',
        ]);

        $category = Category::create([
            'teach_type_id' => $request->teach_type_id,
            'name_ru' => $request->name_ru,
            'name_uz' => $request->name_uz,
            'status_id' => $request->status_id,
        ]);
      // dd($sub_categories);
      return redirect()->route('categories.index', app()->getLocale());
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
        $category = Category::find($id);
        $statuses = Status::get();
        $teach_types = Teach_type::get();
        return view('moderator.category.edit', compact('category', 'statuses', 'teach_types', 'language'));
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
            'teach_type_id' => 'required',
            'name_uz'=>'required',
            'name_ru'=>'required',
            'status_id' => 'required',
        ]);

        $category = Category::find($id);
        $category->update($request->all());
        return redirect()->route('categories.index', app()->getLocale());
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
