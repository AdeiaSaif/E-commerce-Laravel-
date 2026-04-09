<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\add_prod;

class searchController extends Controller
{
    function search(Request $req){
        return view("search",['products'=>add_prod::where('title', 'LIKE', '%' . $req->keyword . '%')->get(),'key'=>$req->keyword]);
    }
    function search_by_filter(Request $req){
        return view("search",['products'=>add_prod::where('title', 'LIKE', '%' . $req->keyword . '%')->where('ctg',$req->ctg_filter)->get(),'key'=>$req->keyword]);

    }
}
