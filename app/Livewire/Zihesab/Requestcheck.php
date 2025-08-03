<?php

namespace App\Livewire\Zihesab;

use App\Models\Request as RequestAlias;
use App\Models\Requestkala;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Requestcheck extends Component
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
        if($confirming->is_moaven==0 && $confirming->is_zihesab==0){
            $this->isconfirmed=false;
        }
        else{
            $this->isconfirmed=true;
        }
        $requestkalas=Requestkala::where('request_id',$requestid)->get();
        $this->temprequestkalas=$requestkalas;
        foreach($requestkalas as $requestkala){
//            dd($requestkala);
            $this->requestnumber[$requestkala->id]=$requestkala->request_number;
            $this->acceptednumber[$requestkala->id]=$requestkala->request_number;
        }
        $confirming->iszihesab_checked=true;
        $confirming->update();

    }


    public function deleting($requestkalaid){
        $requekalafordelete= RequestAlias::where('id', $this->requestid)->first();

        if($requekalafordelete->is_moaven==0 && $requekalafordelete->is_zihesab==0){
            $deleterequestkala=Requestkala::where('id',$requestkalaid)->delete();
            if(Requestkala::where('request_id',$this->requestid)->get()->count()==0){
                $requekalafordelete->delete();
                $this->alert('success','درخواست کاملا حذف شد',['position' => 'center']);
                $this->redirect('/zihesab/requests');

            }
            $this->alert('success','با موفقیت حذف شد',['position' => 'bottom-start']);
        }
    }
    public function updaterequestkala(){
        $requestkala=Requestkala::where('request_id', $this->requestid)->get();
        foreach ($requestkala as $req){
            if($this->acceptednumber[$req->id]>$req->kala->inventory){
                $this->alert('success',$req->kala->name.'از مقدار موجودی بیشتر است',['position' => 'bottom-start']);
               return;
            }
        }

        $requestt = RequestAlias::where('id', $this->requestid)->firstorfail();
        $requestt->is_zihesab=true;
        $requestt->zihesab_id=$this->user_id;
        $requestt->update();

        foreach ($requestkala as $req) {

            $req->accepted_number=$this->acceptednumber[$req->id] ;

            $req->update();

        }
        $this->alert('success','تغییرات اعمال شد',['position' => 'bottom-start']);
        $this->isconfirmed=true;
    }

    public function render()
    {
        $request=Requestkala::where('request_id',$this->requestid)->paginate(20);
        if(count($request)==0){
            $this->redirect('/zihesab/requests');
        }
        return view('livewire.zihesab.requestcheck',compact('request'))->extends('layouts.master')->section('main');
    }
}
