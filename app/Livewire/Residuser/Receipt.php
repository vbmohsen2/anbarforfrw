<?php

namespace App\Livewire\Residuser;

use App\Livewire\Kala;
use App\Models\Resid;
use App\Models\Receipt as Receiptmodel;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use  NumberToWords\NumberToWords;



class Receipt extends Component
{
    use LivewireAlert;
    public $numbers=[];
    public $description=[];
    public $price=[];
    public $receipt;
    public $sum=[];
    public $deilvery;

    public $kalas;
    public $showaddkalaform=false;
    public $search;
    public $kalatype;
    public $requestnumberinkala = [];
    public $priceinkala = [];

    public $receiptdetails;

    public $isconfirmed;
    public function mount($receipt){
        $this->receipt=$receipt;
        $confirming=Receiptmodel::where('id',$receipt)->firstOrFail();
        $this->receiptdetails=$confirming;
        $this->deilvery=$confirming->delivery;
        if($confirming->is_moaven==0 && $confirming->is_zihesab==0 ){
            $this->isconfirmed=false;

        }
        else{
            $this->isconfirmed=true;
        }

///////////////////////////////////////////


        $residss = Resid::where('receipt_id', $receipt)->get();

        $this->tempresids = $residss;
        foreach ($residss as $resd) {
            $this->numbers[$resd->id] = $resd->numbers;
            $this->description[$resd->id]=$resd->description;
            $this->price[$resd->id]=number_format($resd->price, 0, '.', ',');

        }
        if(!$this->isconfirmed){

            $this->kalas = \App\Models\Kala::whereNotIn('id', Resid::where('receipt_id', $this->receiptdetails->id)->pluck('kala_id'))->get()->take(10);
        }

    }


    public function deleting($residid){
        $receiptfordelete= Receiptmodel::where('id', $this->receipt)->first();

        if($receiptfordelete->is_moaven==0 && $receiptfordelete->is_zihesab==0){
            $deleteresid=Resid::where('id',$residid)->delete();
            if(Resid::where('receipt_id',$this->receipt)->get()->count()==0){
                $receiptfordelete->delete();
                $this->alert('success','رسید کاملا حذف شد',['position' => 'center']);
                $this->redirect('/Receipts');

            }
            $this->alert('success','با موفقیت حذف شد',['position' => 'bottom-start']);
        }
    }

    public function updateresid(){

        $this->receiptdetails->delivery=$this->deilvery;
        $this->receiptdetails->update();
        $residss = Resid::where('receipt_id', $this->receipt)->get();

        foreach ($residss as $resd) {
            $resd->numbers=$this->numbers[$resd->id] ;
            $resd->description=$this->description[$resd->id];
            $resd->price=intval(str_replace(',', '',$this->price[$resd->id]));
            $resd->update();
            $this->alert('success','تغییرات اعمال شد',['position' => 'bottom-start']);
        }

    }
    public function print(){
            return $this->redirect('/ReceiptPrint/'.$this->receipt);
    }

    public function archive()
    {
        $this->receiptdetails->is_archived=true;
        $this->receiptdetails->update();
        $this->alert('success','بایگانی شد',['position' => 'bottom-center']);
    }


    public function addtodraft($keyy,$requestedvalue=0)
    {

        if($requestedvalue==0){
            $this->alert('success',' تعداد نباید خالی باشد',['position' => 'center']);
            return;
        }

        if(!isset($this->priceinkala[$keyy])){
            return;
        }
        $price=intval(str_replace(',', '',$this->priceinkala[$keyy]));
        $receiptdraftt = new Resid();

        $receiptdraftt=$receiptdraftt::where('kala_id', $keyy)->where('Receipt_id',$this->receiptdetails->id)->first();

        if ($receiptdraftt) {
                $this->alert('info','رکورد تکراری');
                return;
        }

        if (isset($this->requestnumberinkala[$keyy])&&isset($this->priceinkala[$keyy])) {
            $receiptdraft = new Resid();
            $receiptdraft->kala_id = $keyy;

            $receiptdraft->receipt_id=$this->receiptdetails->id;
//            $receiptdraft->user_id = $this->user_id;
//            $receiptdraft->delivery="قدرتی";//todo
            $receiptdraft->numbers = $this->requestnumberinkala[$keyy];
            $receiptdraft->price = intval(str_replace(',', '',$this->priceinkala[$keyy]));

//            $draftt->status=0;
            $receiptdraft->save();
            return redirect('/Receipt/'.$this->receiptdetails->id);
//            $this->alert('info', \App\Models\Kala::where('id', $keyy)->first()->name.' اضافه شد ',['position' => 'bottom-start']);


        }




//        foreach ($this->requestnumber as $key => $value) {
//            dump("Input $key: $value");
//
//        }
//        dd($this->requestnumber[0]);
//        dd($key);

    }


    public function savekala()
    {
        $newkala=new \App\Models\Kala();
        $newkala->name=$this->search;
        $newkala->kalatype_id=$this->kalatype;
        $newkala->save();
        $this->showaddkalaform=false;
        $this->alert('success','کالای جدید ثبت شد',['position' => 'center']);

    }
    public function render()
    {

        $resids=Resid::where('receipt_id',$this->receipt)->paginate(30);

        $search = $this->search;
        if ($search) {
            $this->kalas = \App\Models\Kala::whereNotIn('id', Resid::where('receipt_id', $this->receiptdetails->id)->pluck('kala_id'))->
            where('name', 'like', '%' . $search . '%')->limit(10)->get();
        }
        else{
            $this->kalas = \App\Models\Kala::whereNotIn('id', Resid::where('receipt_id', $this->receiptdetails->id)->pluck('kala_id'))->get()->take(10);
        }

        $search = $this->search;
//
//            $this->kalas = \App\Models\Kala::where('name', 'like', '%' . $search . '%')->limit(20)->get();
//        } else {
//            $this->kalas = \App\Models\Kala::all()->take(10);
//        }
        //todo if there is no resid show or return back to other page

        return view('livewire.residuser.receipt',compact('resids'))->extends('layouts.master')->section('main');
    }
}
