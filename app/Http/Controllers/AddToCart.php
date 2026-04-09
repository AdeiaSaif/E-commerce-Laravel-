<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\addToCartModel;

class AddToCart extends Controller
{
    function add_to_cart(Request $req)
    {
        $message="Updated your Order";
        $cart = addToCartModel::where('product_id', $req->id)->first();

        if($cart)
        {
            $cart->qty = $cart->qty + $req->qty;
            $cart->save();
        }
        else
        {
            $add = new addToCartModel();
            $message='Added to cart';
            $add->title = $req->title;
            $add->product_id = $req->id;
            $add->ctg = $req->ctg;
            $add->price = $req->price;
            $add->desc = $req->desc;
            $add->image = $req->image;
            $add->qty = $req->qty;

            $add->save();
        }

        $req->session()->flash('done',$message);
        return redirect("/shop");
    }
    function show_cart(){
        return view("addToCart",["cart_items"=>addToCartModel::all()]);
    }
    function remove(Request $req){
        $del=addToCartModel::where("id",$req->id)->delete();
        return back()->with('done', 'Updated your Order');
    }
}