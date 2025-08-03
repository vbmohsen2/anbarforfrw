<?php

namespace App\Livewire\Moaven;

use App\Http\Controllers\convertdate;
use App\Models\Receipt;
use App\Models\Resid;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Receipts extends Component
{
    use LivewireAlert;
    public $user_id;

    public $receipts;
    public $resids;
    public $searchid;
    public $searchismoaven;
    public $searchiszihesab;
    public $searchstartdate,$searchenddate,$searchinischecked;

    public function mount(){
//        $this->user_id=auth()->user()->id;
        $this->resids=new Resid();
        if($this->resids->count()==0){
            return redirect('residkalasearch')->with('success','رسیدی وجود ندارد');
        }
        $this->searchismoaven='';
        $this->searchiszihesab='';
    }
    public function deleting($draftid)
    {

        $receiptfordelite=Receipt::where('id', $draftid)->first();

        if($receiptfordelite->is_moaven==0 && $receiptfordelite->is_zihesab==0){
            $receiptfordelite->delete();
            $this->alert('success','با موفقیت حذف شد',['position' => 'bottom-start']);

        }
        else{
            $this->alert('info','به دلیل تائید یکی از مراجع قابل حذف نمی باشد',['position' => 'bottom-start']);
        }
    }
    public function render()
    {
        if (auth()) {
            $success = session('success');
            if (isset($success)) {
                $this->alert('success', $success, ['position' => 'center']);
            }
        }
        $searchismoaven = $this->searchismoaven;
//        $searchiszihesab = $this->searchiszihesab;
        $searchenddate =$this->searchenddate;
        $searchstartdate = $this->searchstartdate;

        $receiptss=Receipt::query();
//        orderby('id','desc')->
        $receiptss->where('id', 'like', '%' . $this->searchid . '%')
            ->where('is_zihesab',true)
            ->orderBy('id','desc');

        if($searchismoaven!=null){
            $receiptss->
            where('is_moaven',$searchismoaven);
        }
//        if($searchiszihesab!=null)
//        {
//            $receiptss
//                ->where('is_zihesab',$searchiszihesab);
//        }

        if($this->searchinischecked!=null)
        {
            $receiptss
                ->where('ismoaven_checked',$this->searchinischecked);
        }
        if ($searchenddate != null) {

            $searchenddate= convertdate::converttogre($this->searchenddate);

            $receiptss
                ->where('created_at','<=',$searchenddate);
        }
        if ($searchstartdate != null) {

            $searchstartdate= convertdate::converttogre($this->searchstartdate);

            $receiptss
                ->where('created_at','>=',$searchstartdate);
        }



        $receiptss=$receiptss->paginate(20);
        return view('livewire.moaven.receipts',compact('receiptss'))->extends('layouts.master')->section('main');
    }

}
