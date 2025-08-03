<?php

namespace App\Livewire\Amval;

use App\Models\OrderDraft;
use App\Models\Request as RequestAlias;
use App\Models\Requestkala;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;


class Havalerequest extends Component
{
    use LivewireAlert;
    public $requestid;
    public $requestdetails;
    public $user_id;
    public $requestnumber=[];
    public $acceptednumber=[];
    public $isconfirmed;
    public $temprequestkalas;


    public function mount($requestid){

        $this->user_id=auth()->user()->id;

        $this->requestid=$requestid;
        $confirming=RequestAlias::where('id',$requestid)->firstOrFail();
        $this->requestdetails=$confirming;
//        if($confirming->is_moaven==0 && $confirming->is_zihesab==0){
//            $this->isconfirmed=false;
//        }
//        else{
//            $this->isconfirmed=true;
//        }
        $requestkalas=Requestkala::where('request_id',$requestid)->get();
        $this->temprequestkalas=$requestkalas;
        foreach($requestkalas as $requestkala){
//            dd($requestkala);
            $this->requestnumber[$requestkala->id]=$requestkala->request_number;
            $this->acceptednumber[$requestkala->id]=$requestkala->request_number;
        }
//        $confirming->iszihesab_checked=true;
//        $confirming->update();

    }
    public function converttohavale()
    {
        $requestkala=Requestkala::where('request_id', $this->requestid)->get();
        foreach ($requestkala as $req){
            if($req->accepted_number>$req->kala->inventory){
                $this->alert('success',$req->kala->name.'از مقدار موجودی بیشتر است',['position' => 'bottom-start']);
                return;
            }
        }
        if(OrderDraft::all()->count()!=0){
            $this->alert('success',' پیش نویس حواله باید خالی باشد',['position' => 'center']);
            return;
        }
        else{

            if(\App\Models\Order::where('request_id',$this->requestid)->count()!=0){
                $this->alert('success',' حواله این درخواست قبلا ایجاد شده است',['position' => 'center']);
                return;
            }

                foreach ($requestkala as $req) {
                    $orderdraft = new OrderDraft();
                    $orderdraft->kala_id=$req->kala_id;
                    $orderdraft->user_id=$this->user_id;
                    $orderdraft->asker=$this->requestdetails->user_id;
                    $orderdraft->request_id=$this->requestdetails->id;
                    $orderdraft->numbers=$req->accepted_number;
                    $orderdraft->price=$req->kala->price;
                    $orderdraft->save();
                }

                return $this->redirect('/amval/drafthavale');

        }


    }

    public function render()
    {
        $request=Requestkala::where('request_id',$this->requestid)->paginate(20);

        return view('livewire.amval.havalerequest',compact('request'))->extends('layouts.master')->section('main');
    }
}
