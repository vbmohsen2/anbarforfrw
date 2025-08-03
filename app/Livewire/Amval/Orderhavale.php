<?php

namespace App\Livewire\Amval;

use App\Models\Kala;
use App\Models\Order;
use App\Models\OrderHavale as Havale;
use App\Models\OrderHavale as Havales;
use App\Models\Resid;
use App\Models\User;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Orderhavale extends Component
{
    use LivewireAlert;

    protected $rules = [
        'numbers.*' => 'required | not_in:0',
        'asker'=>'required',
        'deilvery'=>'required'

    ];
    protected $messages=[
        'numbers.*.required' => 'مقدار نباید خالی باشد',
        'numbers.*.not_in' => 'مقدار نباید صفر باشد',
        'asker'=>'نباید خالی باشد',
        'deilvery'=>'نباید خالی باشد'
    ];
    public $numbers = [];
    public $description = [];
    public $price;
    public $orders;
    public $sum = [];
    public $deilvery;
    public $asker, $user, $delivery;
    public $orderdetails;

    public $isconfirmed;


    public $kalas;
    public $search;
    public $requestnumber=[];
    public $priceinkala=[];
    public function mount($order)
    {
        $this->orders = $order;
        $confirming = Order::where('id', $order)->firstOrFail();
        $this->orderdetails = $confirming;
        $this->deilvery = $confirming->delivery;
        $this->user = User::where('is_active', true)->get();
        $this->asker = $confirming->asker;
        $this->deilvery = $confirming->delivery;
        if ($confirming->is_moaven == 0 && $confirming->is_zihesab == 0) {
            $this->isconfirmed = false;
        } else {
            $this->isconfirmed = true;
        }
///////////////////////////////////////////


        $orderhavale = Havales::where('Orders_id', $order)->get();
        $this->order = $orderhavale;
        foreach ($orderhavale as $ord) {
            $this->numbers[$ord->id] = $ord->numbers;
            $this->description[$ord->id] = $ord->description;
            $this->price[$ord->id] = number_format($ord->price, 0, '.', ',');

        }
        if(!$this->isconfirmed){

            $this->kalas = \App\Models\Kala::whereNotIn('id', Havales::where('orders_id', $this->orderdetails->id)->pluck('kala_id'))->get()->take(10);
        }
    }
    public function print(){
        return $this->redirect('/amval/havaleprint/'.$this->orders);
    }

    public function deleting($havaleid)
    {
        $orderfordelete = Order::where('id', $this->orders)->first();

        if ($orderfordelete->is_moaven == 0 && $orderfordelete->is_zihesab == 0) {
            $havale = Havale::where('id', $havaleid)->delete();
            if (Havale::where('orders_id', $this->orders)->get()->count() == 0) {
                $orderfordelete->delete();
                $this->alert('success', 'رسید کاملا حذف شد', ['position' => 'center']);
                $this->redirect('/amval/orders');

            }
            $this->alert('success', 'با موفقیت حذف شد', ['position' => 'bottom-start']);
        }
    }

    public function updateNumber($index,$kala_id ,$oldvalue,$newValue)
    {
        // Check if the new value exceeds the limit in the inventory column
        $inventoryLimit = Kala::where('id', $kala_id)
            ->value('inventory'); // Adjust this value based on your requirements

        if ($newValue < $inventoryLimit) {
            // Update the number if it's within the limit
            $this->numbers[$index] = $newValue;
        } else {

//            $this->numbers[$index]=$oldvalue;
            // Handle the case where the new value exceeds the limit (e.g., show an error message)
            $this->alert('warning', ' موجودی این کالا :'.$inventoryLimit."میباشد"
                ,['position'=>'center']);
            return;
        }

    }

    public function archive()
    {
        $this->orderdetails->is_archived=1;
        $this->orderdetails->update();
        $this->alert('success', 'بایگانی شد', ['position' => 'center']);
    }
    public function updatehavalee()
    {

        $this->validate();


        if (!$this->isconfirmed) {
            $orderss = Havale::where('orders_id', $this->orders)->get();
            foreach ($orderss as $ord) {
                if($ord->kala->inventory<$this->numbers[$ord->id])
                {
                    $this->alert('success',' موجودی کالای '.$ord->kala->name.'از مقدار وارد شده کمتر است', ['position' => 'bottom-start']);
                    return;
                }
            }

            $this->orderdetails->delivery = $this->deilvery;
            $this->orderdetails->asker = $this->asker;
            $this->orderdetails->update();


            foreach ($orderss as $ord) {
                $ord->numbers = $this->numbers[$ord->id];
                $ord->description = $this->description[$ord->id];
                $ord->price = intval(str_replace(',', '', $this->price[$ord->id]));
                $ord->update();
                $this->alert('success', 'تغییرات اعمال شد', ['position' => 'bottom-start']);
            }
        }

    }



    public function addtoorder($keyy,$requestedvalue=0)
    {

        if ($requestedvalue == 0) {
            $this->alert('info', ' تعداد نباید خالی باشد', ['position' => 'center']);
            return;
        }
        if($requestedvalue>Kala::where('id',$keyy)->value('inventory')){
            $this->alert('info', 'تعداد بیشتر از مقدار موجودی است', ['position' => 'center']);
            return;
        }

        $pricee=Kala::where('id',$keyy)->value('price');
        $receiptdraftt = new \App\Models\OrderHavale();

        $receiptdraftt=$receiptdraftt::where('kala_id', $keyy)->where('orders_id',$this->orderdetails->id)->first();

        if ($receiptdraftt) {
            $this->alert('info','رکورد تکراری');
            return;
        }

        if (isset($this->requestnumber[$keyy])) {
            $receiptdraft = new \App\Models\OrderHavale();
            $receiptdraft->kala_id = $keyy;

            $receiptdraft->orders_id=$this->orderdetails->id;
//            $receiptdraft->user_id = $this->user_id;
//            $receiptdraft->delivery="قدرتی";//todo
            $receiptdraft->numbers = $this->requestnumber[$keyy];
            $receiptdraft->price = $pricee;

//            $draftt->status=0;
            $receiptdraft->save();
            return redirect('/amval/order/'.$this->orderdetails->id);
//            $this->alert('info', \App\Models\Kala::where('id', $keyy)->first()->name.' اضافه شد ',['position' => 'bottom-start']);


        }
    }


    public function render()
    {
        $havales = Havales::where('orders_id', $this->orders)->paginate(30);
        if(!$this->isconfirmed) {
            $search = $this->search;
            if ($search) {
                $this->kalas = \App\Models\Kala::whereNotIn('id', \App\Models\OrderHavale::class::where('orders_id', $this->orderdetails->id)->pluck('kala_id'))->
                where('name', 'like', '%' . $search . '%')->where('inventory','!=',0)->limit(10)->get();
            } else {
                $this->kalas = \App\Models\Kala::whereNotIn('id', \App\Models\OrderHavale::where('orders_id', $this->orderdetails->id)->pluck('kala_id'))->where('inventory', '!=', 0)->get()->take(10);
            }
        }
        return view('livewire.amval.orderhavale', compact('havales'))->extends('layouts.master')->section('main');
    }
}
