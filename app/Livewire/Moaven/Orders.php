<?php

namespace App\Livewire\Moaven;

use App\Http\Controllers\convertdate;
use App\Models\Order;
use App\Models\OrderHavale;
use App\Models\Receipt;
use Livewire\Component;

class Orders extends Component
{
//    public $user_id=1;

    public $receipts;
    public $orderhavale;
    public $searchid;
    public $searchismoaven;
    public $searchiszihesab,$searchrequestid;
    public $searchstartdate,$searchenddate,$searchinischecked;
    public function mount(){
//        $this->user_id=auth()->user()->id;
        $this->orderhavale=new OrderHavale();
        if($this->orderhavale->count()==0){
            return redirect('moaven/receipts')->with('success','رسیدی وجود ندارد');
        }
        $this->searchismoaven='';
        $this->searchiszihesab='';
    }

    public function deleting($draftid)
    {

        $orderfordetails=Order::where('id', $draftid)->first();

        if($orderfordetails->is_moaven==0 && $orderfordetails->is_zihesab==0){
            $orderfordetails->delete();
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

        $orderss=Order::query();
//        orderby('id','desc')->
        $orderss->where('id', 'like', '%' . $this->searchid . '%')
            ->where('is_zihesab',true)
            ->orderBy('id','desc');

        if($searchismoaven!=null){
            $orderss->
            where('is_moaven',$searchismoaven);
        }
        if($this->searchrequestid!=null){
            $orderss
                ->where('request_id','like', '%'.$this->searchrequestid.'%');
        }
//        if($searchiszihesab!=null)
//        {
//            $orderss
//                ->where('is_zihesab',$searchiszihesab);
//        }

        if($this->searchinischecked!=null)
        {
            $orderss
                ->where('ismoaven_checked',$this->searchinischecked);
        }
        if ($searchenddate != null) {

            $searchenddate= convertdate::converttogre($this->searchenddate);

            $orderss
                ->where('created_at','<=',$searchenddate);
        }
        if ($searchstartdate != null) {

            $searchstartdate= convertdate::converttogre($this->searchstartdate);

            $orderss
                ->where('created_at','>=',$searchstartdate);
        }



        $orderss=$orderss->paginate(20);
        return view('livewire.moaven.orders',compact('orderss'))->extends('layouts.master')->section('main');
    }

}
