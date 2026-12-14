<?php

namespace App\Http\Controllers\Moderator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\News;

class NewsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $news = News::where('status_id', 2)->paginate(10);
        return view('moderator.news.index', compact('news'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('moderator.news.create');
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
            'title_ru'=>'required',
            'title_uz'=>'required',
            'description_ru' => 'required',
            'description_uz'=>'required',
            'text_uz' => 'required',
            'text_ru' => 'required',
            'img_url' => 'nullable|image',
        ]);

        if ($request->hasFile('img_url')) {
            $folder = date('Y-m-d');
            $avatar = $request->file('img_url')->store("images/{$folder}");
       }else{
            $avatar = '';
       }

       
        $news = News::create([
            'title_ru' => $request->title_ru,
            'title_uz' => $request->title_uz,
            'description_ru' => $request->description_ru,
            'description_uz' => $request->description_uz,
            'text_uz' => $request->text_uz,
            'text_ru' => $request->text_ru,
            'img_url' => $avatar,
            'user_id' => auth()->user()->id,
            'status_id' => 2,
        ]);
        // dd($news);
        return redirect()->route('news.index', app()->getLocale());
              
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
        $new = News::find($id);
        return view('moderator.news.edit', compact('new', 'language'));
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
            'title_ru'=>'required',
            'title_uz'=>'required',
            'description_ru' => 'required',
            'description_uz'=>'required',
            'text_uz'=>'required',
            'text_ru'=>'required',
            'img_url' => 'nullable|image',
        ]);

        if ($request->hasFile('img')) {
            $folder = date('Y-m-d');
            $avatar = $request->file('img')->store("images/{$folder}");
        }else{
            $avatar = $request->img_now;
        };

        $new = News::find($id);
        $new->update([
            'title_ru' => $request->title_ru,
            'title_uz' => $request->title_uz,
            'description_ru' => $request->description_ru,
            'description_uz' => $request->description_uz,
            'text_uz' => $request->text_uz,
            'text_ru' => $request->text_ru,
            'img_url' => $avatar,
        ]);

        return redirect()->route('news.index', app()->getLocale());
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
