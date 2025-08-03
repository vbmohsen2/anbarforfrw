<?php

namespace App\Livewire\Residuser;

use App\Http\Controllers\convertdate;
use App\Models\Receipt;
use App\Models\Resid;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;


use Morilog\Jalali\Jalalian;

class Receipts extends Component
{

    use LivewireAlert;
    public $user_id=1;

    public $receipts;
    public $resids;
    public $searchid;
    public $searchismoaven;
    public $searchiszihesab;
    public $searchstartdate,$searchenddate;
    public $isarchived;
    public function mount(){
        $this->isarchived=0;
        $this->user_id=auth()->user()->id;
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
        $searchiszihesab = $this->searchiszihesab;
        $searchenddate =$this->searchenddate;
        $searchstartdate = $this->searchstartdate;

        $receiptss=Receipt::query();
//        orderby('id','desc')->
        $receiptss->where('id', 'like', '%' . $this->searchid . '%')->orderBy('id','desc');

           if($searchismoaven!=null){
               $receiptss->
                   where('is_moaven',$searchismoaven);
           }
           if($searchiszihesab!=null)
           {
               $receiptss
                   ->where('is_zihesab',$searchiszihesab);
           }
            if($this->isarchived!='')
            $receiptss
                ->where('is_archived',$this->isarchived);

//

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


//        if($searchstartdate && $searchenddate) {
//            $convertedsearchstartdate='';
//            $convertedsearchenddate='';
//            if ($searchstartdate) {
//                $convertedsearchstartdate = convertdate::converttogre($searchstartdate);
//                $receiptss=Receipt::where('created_at','<=',$convertedsearchstartdate);
//            }
//            if($searchenddate){
//                $convertedsearchenddate=convertdate::converttogre($searchenddate);
//            }
//
//
//           $receiptss->wherebetween('created_at',[$convertedsearchstartdate,$convertedsearchenddate]);
//        }

//                ->whereBetween('date_column', [$startDate, $endDate])
//                ->get();

        // دیگر عملیات با نتایج انجام شده


//                Receipt::orderby('id','desc')->where('id', 'like', '%' . $this->searchid . '%')
//                ->paginate(20);


//        where('is_moaven',$this->searchismoaven??null)
//            ->where('is_zihesab',$this->searchiszihesab??null)

        $receiptss=$receiptss->paginate(20);
        return view('livewire.residuser.receipts',compact('receiptss'))->extends('layouts.master')->section('main');
    }
}
