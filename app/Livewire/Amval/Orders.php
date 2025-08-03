<?php

namespace App\Livewire\Amval;

use App\Http\Controllers\convertdate;
use App\Models\Order;
use App\Models\OrderHavale;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;


class Orders extends Component
{
    use LivewireAlert;
    public $user_id=1;

    public $receipts;
    public $orders,$orderhavale;
    public $searchid;
    public $searchismoaven;
    public $searchiszihesab,$searchrequestid;
    public $searchstartdate,$searchenddate;
    public $isarchive=0;
    public function mount(){
        $this->isarchive=0;
        $this->user_id=auth()->user()->id;
        $this->orders=new OrderHavale();
        if($this->orders->count()==0){
            return redirect('/amval/createhavale')->with('success','رسیدی وجود ندارد');
        }
        $this->searchismoaven='';
        $this->searchiszihesab='';
    }
    public function deleting($draftid)
    {

        $orderfordellite=Order::where('id', $draftid)->first();

        if($orderfordellite->is_moaven==0 && $orderfordellite->is_zihesab==0){
            $orderfordellite->delete();
            $this->alert('success','با موفقیت حذف شد',['position' => 'bottom-start']);

        }
        else{
            $this->alert('info','به دلیل تائید یکی از مراجع قابل حذف نمی باشد',['position' => 'bottom-start']);
        }
    }
    public function render()
    {
//        if (auth()) {
//            $success = session('success');
//            if (isset($success)) {
//                $this->alert('success', $success, ['position' => 'center']);
//            }
//        }
        $searchismoaven = $this->searchismoaven;
        $searchiszihesab = $this->searchiszihesab;
        $searchenddate = $this->searchenddate;
        $searchstartdate = $this->searchstartdate;

        $orderss = order::query();
//        orderby('id','desc')->
        $orderss->where('id', 'like', '%' . $this->searchid . '%')->orderBy('id', 'desc');

        if ($searchismoaven != null) {
            $orderss->
            where('is_moaven', $searchismoaven);
        }
        if ($searchiszihesab != null) {
            $orderss
                ->where('is_zihesab', $searchiszihesab);
        }
        if ($this->isarchive != '') {
        $orderss->where('is_archived', $this->isarchive);
         }
        if($this->searchrequestid!=null){
            $orderss
                ->where('request_id','like', '%'.$this->searchrequestid.'%');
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


//        if($searchstartdate && $searchenddate) {
//            $convertedsearchstartdate='';
//            $convertedsearchenddate='';
//            if ($searchstartdate) {
//                $convertedsearchstartdate = convertdate::converttogre($searchstartdate);
//                $orderss=Receipt::where('created_at','<=',$convertedsearchstartdate);
//            }
//            if($searchenddate){
//                $convertedsearchenddate=convertdate::converttogre($searchenddate);
//            }
//
//
//           $orderss->wherebetween('created_at',[$convertedsearchstartdate,$convertedsearchenddate]);
//        }

//                ->whereBetween('date_column', [$startDate, $endDate])
//                ->get();

        // دیگر عملیات با نتایج انجام شده


//                Receipt::orderby('id','desc')->where('id', 'like', '%' . $this->searchid . '%')
//                ->paginate(20);


//        where('is_moaven',$this->searchismoaven??null)
//            ->where('is_zihesab',$this->searchiszihesab??null)

        $orderss=$orderss->paginate(20);
        return view('livewire.amval.orders',compact('orderss'))->extends('layouts.master')->section('main');
    }
}
