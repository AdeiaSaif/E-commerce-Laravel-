<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\email;

class EmailController extends Controller
{
    function sendmail(Request $req){
        Mail::to($req->mail)->send(new email("I am ready to get your New Stuff....", "Subscribed"));
        return redirect("/")->with('status', 'Email sent successfully!');;
    }
}
