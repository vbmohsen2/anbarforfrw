<?php

namespace App\Livewire\Amval;

use App\Models\Request;
use App\Models\Requestkala;
use Livewire\Component;

class HavaleRequests extends Component
{

    public $requestkalas;

    public function mount()
    {


        if (Request::all()->count() == 0) {
            return redirect()->to('amval/orders')->with('nothavale', 'درخواستی تا بحال ثبت نشده است');
        }
        $this->requestkalas=new Requestkala();
    }


    public function render()
    {
//        if(auth()){
//            $success=session('success');
//            if(isset($success)){
//                $this->alert('success', $success,['position' => 'center']);
//            }
//        }
        $requests=Request::where('is_zihesab',true)->where('is_moaven',true)->orderby('id','desc')->paginate(20);


        return view('livewire.amval.havale-requests',compact('requests'))->extends('layouts.master')->section('main');



    }
}
