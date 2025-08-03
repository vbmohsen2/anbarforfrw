<?php

namespace App\Http\Controllers;

use App\Models\Draft;
use App\Models\Order;
use App\Models\Receipt;
use App\Models\ReceiptDraft;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class Sessioncontroller extends Controller
{
    public function create(){
        return view('sessions.login');
    }
    public function store(){
        $attributes=request()->validate([
            'username'=>'required',
            'password'=>'required'
        ]);
        if(! auth()->attempt($attributes)){
            throw ValidationException::withMessages([
                'username'=>'نام کاربری یا رمز اشتباه است'
            ]);
        }
//        dd(auth()->user()->type);

        session()->regenerate();
        return redirect('/')->with('success','خوش آمدید!');
//        switch (auth()->user()->usertype_id){
////            case 1: admin case:2 moaven case3:zihesab case 4:resid case 5:havale case 6:requestuser
//            case 6://requestuser
//                if(Draft::where('user_id',auth()->user()->id)->count()!=0){
//                    return redirect('drafting')->with('success','خوش آمدید!');
//                }
//                return redirect('requests')->with('success','خوش آمدید!');
//                break;
//
//
//            case 5://havale user
//                if(Order::all()->count()==0){
//                    return redirect('/amval/orders')->with('success','خوش آمدید!');
//                }
//                return redirect('/amval/orders')->with('success','خوش آمدید!');
//
//            break;
//
//            case 4://resid user
//                if(Receipt::all()->count()==0){
//                    return redirect('/residkalasearch')->with('success','خوش آمدید!');
//                }
//                return redirect('Receipts')->with('success','خوش آمدید!');
//                break;
//            case 3://zihesabuser
//
//                //todo
////                if(Receipt::all()->count()==0){
//                    return redirect('/zihesab/requests')->with('success','خوش آمدید!');
//
////                return redirect('Receipts')->with('success','خوش آمدید!');
//                break;
//            case 2://moaven
//
//                //todo
////                if(Receipt::all()->count()==0){
//                return redirect('/moaven/requests')->with('success','خوش آمدید!');
//
////                return redirect('Receipts')->with('success','خوش آمدید!');
//                break;
//            case 1:
//                return redirect('/')->with('success','خوش آمدید!');
//                break;
//
//        }

    }
    public function destroy(){
        auth()->logout();

        return redirect('/login')->with("success",'Goodbye!');
    }
}
