<?php

namespace App\Livewire\Residuser;


use App\Models\Receipt as Receiptmodel;
use App\Models\Resid;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use NumberToWords\NumberToWords;

class Receiptprint extends Component
{
    use LivewireAlert;
    public $numbers=[];
    public $description=[];
    public $price=[];
    public $receipt;
    public $sum=[];
    public $isconfirmed;
    public $receiptdetails;
    public function mount($receipt){
        $this->receipt=$receipt;
        $confirming=Receiptmodel::where('id',$receipt)->firstOrFail();
        $this->receiptdetails=$confirming;

        if($confirming->is_moaven==0 && $confirming->is_zihesab==0 ){
            $this->isconfirmed=false;
        }
        else{
            $this->isconfirmed=true;
        }
        $residss = Resid::where('receipt_id', $receipt)->get();
        $this->tempresids = $residss;
        foreach ($residss as $resd) {
            $this->numbers[$resd->id] = $resd->numbers;
            $this->description[$resd->id]=$resd->description;
            $this->price[$resd->id]=number_format($resd->price, 0, '.', ',');

        }
    }

    public function render()
    {
        $resids=Resid::where('receipt_id',$this->receipt)->paginate(50);
        return view('livewire.residuser.receiptprint',compact('resids'))->extends('layouts.print')->section('main');
    }
}
