<?php

namespace App\Http\Controllers\Moderator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Response;

class AjaxController extends Controller
{
    public function get_category(Request $request)
    {
    	$categories = DB::select('select * from categories where categories.teach_type_id = '.$request->id);
	    return Response::json($categories);
    }

    public function get_sub_category(Request $request)
    {
        //dd($request->id);
    	$sub_categories = DB::select('select * from sub_categories where sub_categories.category_id = '.$request->id);
	    return Response::json($sub_categories);
    }
}
