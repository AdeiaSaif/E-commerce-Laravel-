<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\add_prod;

class shopController extends Controller
{
    function shop(){
        return view("shop",['products'=>add_prod::all()]);
    }

}
