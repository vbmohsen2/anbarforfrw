<?php

namespace App\Livewire\Amval;

use App\Models\Kala;
use App\Models\OrderDraft;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class Createhavale extends Component
{
    use WithPagination;
    use LivewireAlert;


    public $search;
    public $allkalas;
    public $requestnumber = [];
    public $user_id;
    public $date;
    public function mount()
    {
        $this->user_id=auth()->user()->id;

//        $this->allkalas = Kala::all();
        $orderdraft= OrderDraft::all();
        foreach ($orderdraft as $draft) {
            $this->requestnumber[$draft->kala_id] = $draft->numbers;
//            $this->price[$draft->kala_id]=number_format($draft->price, 0, '.', ',');
        }

    }

    public function addtodraft($keyy,$requestedvalue=0)
    {

        if(!isset($keyy)){
            $this->alert('error','خطا',['position' => 'center']);
            return;
        }
        $orderdraftt = new OrderDraft();
        $orderdraftt = $orderdraftt::where('kala_id', $keyy)->first();
        $kalainventory=Kala::where('id', $keyy)->value('inventory');
        if($kalainventory<$requestedvalue){
            $this->alert('warning', 'تعداد کالا از مقدار وارد شده کمتر است');
        return;
        }
        if ($orderdraftt) {
            if ($orderdraftt->numbers == $requestedvalue) {
                $this->alert('info', 'رکورد تکراری');
                return;
            } else {
                $orderdraftt->numbers = $requestedvalue;
                $orderdraftt->save();
                $this->alert(   'info', 'تغییرات اعمال شد');
                return;
            }
        }

        if (isset($this->requestnumber[$keyy])) {
            $orderdraft = new orderdraft();
            $orderdraft->kala_id = $keyy;
            $orderdraft->user_id = $this->user_id;
//            $orderdraft->delivery = "قدرتی";//todo

            $orderdraft->numbers = $this->requestnumber[$keyy];
            $orderdraft->save();
            $this->alert('info', '  کالای&nbsp' . Kala::where('id', $keyy)->first()->name . 'به پیشنویس حواله اضافه شد ', ['position' => 'bottom-start']);

        }
    }
    public function deleting($kalaid)
    {
        if (OrderDraft::where('kala_id', $kalaid)->delete()) {
            unset($this->requestnumber[$kalaid]);
        }
    }
    public function isdraft(){
        return OrderDraft::all()->count();
    }
    public function updatingSearch()
    {
        $this->resetPage();
    }
    public function render()
    {
        $search = $this->search;
        if ($search) {
            $kalas = kala::where('name', 'like', '%' . $search . '%')->where('inventory','!=',0)->paginate(10);
        } else {
            $kalas = kala::where('inventory','!=',0)->paginate(10);
        }
        return view('livewire.amval.createhavale',compact('kalas'))
            ->extends('layouts.master')->section('main');
    }
}
