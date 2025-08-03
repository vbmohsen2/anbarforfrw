<?php

namespace App\Livewire\Moaven;

use App\Models\Kala;
use App\Models\Receipt as Receiptmodel;
use App\Models\Resid;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Receipt extends Component
{
    use LivewireAlert;
    public $numbers=[];
    public $description=[];
    public $price=[];
    public $receipt;
    public $sum=[];
    public $deilvery;

    public $receiptdetails;

    public $isconfirmed;
    public $numbertorword;
    public function mount($receipt){
        $this->receipt=$receipt;
        $confirming=Receiptmodel::where('id',$receipt)->firstOrFail();
        $this->receiptdetails=$confirming;
        $this->deilvery=$confirming->delivery;

        if($confirming->is_moaven==0){
            $this->isconfirmed=false;
        }
        else{
            $this->isconfirmed=true;
        }

        $confirming->ismoaven_checked=true;
        $confirming->update();
///////////////////////////////////////////


        $residss = Resid::where('receipt_id', $receipt)->get();
        $this->tempresids = $residss;
        foreach ($residss as $resd) {
            $this->numbers[$resd->id] = $resd->numbers;
            $this->description[$resd->id]=$resd->description;
            $this->price[$resd->id]=number_format($resd->price, 0, '.', ',');

        }
    }

    public function updateresid(){

        $residsforupdateinventory = Resid::where('receipt_id', $this->receipt)->get();
        foreach ($residsforupdateinventory as $res){
            $kala=Kala::where('id',$res->kala_id)->firstorfail();

            $invtory=$kala->inventory;
            $kala->inventory=$res->numbers+$invtory;
            $kala->price=$res->price;

            $kala->update();
        }

        $this->receiptdetails->is_moaven=true;
        $this->receiptdetails->moaven_id=auth()->user()->id;
        $this->receiptdetails->update();
        $this->alert('success','امضا شد',['position' => 'bottom-start']);
        $this->isconfirmed=true;
    }


    public function print(){
        return $this->redirect('/moaven/ReceiptPrint/'.$this->receipt);
    }



    public function render()
    {


        $resids=Resid::where('receipt_id',$this->receipt)->paginate(30);


        return view('livewire.moaven.receipt',compact('resids'))->extends('layouts.master')->section('main');
    }
}
