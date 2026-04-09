<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\add_prod;

class Add_prodController extends Controller
{
    function added(Request $req){
        $path=$req->file('img')->store('public', 'public');
        add_prod::insert([
        'title'=>$req->title,
        'desc'=>$req->desc,
        'price'=>$req->price,
        'image'=>explode('/',$path)[1],
        'ctg'=>$req->ctg,
        ]);
        return view("display",['products'=>add_prod::all()]);
    }

        function add_db(Request $req){
        $path=$req->file('img')->store('public', 'public');
        add_prod::insert([
        'title'=>$req->title,
        'desc'=>$req->desc,
        'price'=>$req->price,
        'image'=>explode('/',$path)[1],
        'ctg'=>$req->ctg,
        ]);
        return "done";
    }
    function home(){
        return view("home",['products'=>add_prod::take(8)->get()]);
    }
    function display($id){
        return view("display",['info'=>add_prod::find($id)]);
    }
    
}
