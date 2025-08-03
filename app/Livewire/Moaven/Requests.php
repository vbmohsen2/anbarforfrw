<?php

namespace App\Livewire\Moaven;

use App\Http\Controllers\convertdate;
use App\Models\Request;
use App\Models\Requestkala;
use App\Models\User;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Requests extends Component
{
    use LivewireAlert;
    public $searchinrequestid,
        $searchinuserid,
        $searchismoaven,
        $searchiszihesab,
        $searchstartdate,
        $searchenddate,
        $searchinischecked;

    public $user_id;
    public $requestkalas;


    public function mount(){

        if(Request::all()->count()==0){
            return redirect('moaven/receipts')->with('success','رسیدی وجود ندارد');//todo redirect to better page
        }
        $this->requestkalas=new Requestkala();

//        $this->user_id=auth()->user()->id;
    }
    public function render()
    {
        $requests=Request::query();
        $requests->where('id', 'like', '%' . $this->searchinrequestid . '%')
            ->where('is_zihesab',true)
            ->orderby('id','desc');
        if($this->searchismoaven!=null){
            $requests->
            where('is_moaven',$this->searchismoaven);
        }
        if($this->searchinischecked!=null)
        {
            $requests
                ->where('ismoaven_checked',$this->searchinischecked);
        }
//        if($this->searchiszihesab!=null)
//        {
//            $requests
//                ->where('is_zihesab',$this->searchiszihesab);
//        }
        if ($this->searchstartdate != null) {

            $searchenddate= convertdate::converttogre($this->searchstartdate);

            $requests
                ->where('created_at','>=',$searchenddate);
        }
        if ($this->searchenddate != null) {

            $searchenddate= convertdate::converttogre($this->searchenddate);
            $requests->where('created_at','<=',$searchenddate);
        }
        if($this->searchinuserid!=null){
            $user=User::where('name','like','%'.$this->searchinuserid.'%')->get('id');

            $requests->wherein('user_id',$user);

        }


        $requests=$requests->paginate(20);
        return view('livewire.moaven.requests',compact('requests'))->extends('layouts.master')->section('main');
    }
}
