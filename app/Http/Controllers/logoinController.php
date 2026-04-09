<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\signup;

class logoinController extends Controller
{
    function login(Request $req){
 $check=signup::where('email',$req->email)->where('password',$req->password)->first();
        if ($check){
            return redirect("/");
        }
        else{
            return "email or password is not valid";
        }
    }
}
