<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\signup;

class signupController extends Controller
{
    function sign_up(Request $req){
        $check=signup::where('email',$req->email)->first();
        if ($check){
            return "user is already registered try to login";
        }
        else{
        $add=new signup();
        $add->name= $req->name;
        $add->email= $req->email;
        $add->password= $req->password;
        $add->save();
        return redirect("/login_page");}
    }
}
