<?php

namespace App\Livewire\Requestuser;

use App\Models\Requestkala;
use App\Models\Request as RequestAlias;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Morilog\Jalali\Jalalian;
class Request extends Component
{
    use LivewireAlert;
    public $requestid;
    public $requestdetails;
    public $user_id;
    public $requestnumber=[];
    public $isconfirmed;
    public $temprequestkalas;
    public function mount($requestid){
        $this->requestid=$requestid;
        $this->user_id=auth()->user()->id;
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
        }


    }


    public function deleting($requestkalaid){
        $requekalafordelete= RequestAlias::where('id', $this->requestid)->first();

        if($requekalafordelete->is_moaven==0 && $requekalafordelete->is_zihesab==0){
            $deleterequestkala=Requestkala::where('id',$requestkalaid)->delete();
            if(Requestkala::where('request_id',$this->requestid)->get()->count()==0){
                $requekalafordelete->delete();
                $this->alert('success','درخواست کاملا حذف شد',['position' => 'center']);
                $this->redirect('/requests');

            }
            $this->alert('success','با موفقیت حذف شد',['position' => 'bottom-start']);
        }
    }
    public function updaterequestkala(){
        $requestt = Requestkala::where('request_id', $this->requestid)->get();

        foreach ($requestt as $req) {
//            dd($req);
            $req->request_number=$this->requestnumber[$req->id] ;

            $req->update();

        }
        $this->alert('success','تغییرات اعمال شد',['position' => 'bottom-start']);
    }
    public function render()
    {
        $request=Requestkala::where('request_id',$this->requestid)->paginate(20);

        if(count($request)==0){
            $this->redirect('/requests');
        }

        return view('livewire.requestuser.request',compact('request'))->extends('layouts.master')->section('main');
    }
}
