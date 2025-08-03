<?php

namespace App\Livewire\Moaven;

use App\Models\Kala;
use App\Models\Order;
use App\Models\OrderHavale as Havale;
use App\Models\OrderHavale as Havales;
use App\Models\User;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Ordercheck extends Component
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

    public function mount($order)
    {
        $this->orders = $order;
        $confirming = Order::where('id', $order)->firstOrFail();
        $confirming->ismoaven_checked=true;
        $confirming->update();
        $this->orderdetails = $confirming;
        $this->deilvery = $confirming->delivery;
        $this->user = User::where('is_active', true)->get();
        $this->asker = $confirming->asker;
        $this->deilvery = $confirming->delivery;
        if ($confirming->is_moaven == 0) {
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
    }
    public function print(){
        return $this->redirect('/moaven/havaleprint/'.$this->orders);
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
            $this->orderdetails->is_moaven = true;
            $this->orderdetails->moaven_id = auth()->user()->id;
            $this->orderdetails->update();


            foreach ($orderss as $ord) {


                $ord->numbers = $this->numbers[$ord->id];
                $ord->description = $this->description[$ord->id];
                $ord->price = intval(str_replace(',', '', $this->price[$ord->id]));

                $kala=Kala::where('id',$ord->kala_id)->firstorfail();
//                dd($kala);
                $kala->inventory=$kala->inventory-$ord->numbers;
                $kala->update();

                $ord->update();
                $this->alert('success', 'تغییرات اعمال شد', ['position' => 'bottom-start']);
            }
        }
        $this->isconfirmed=true;

    }
    public function render()
    {
        $havales = Havales::where('orders_id', $this->orders)->paginate(30);
        return view('livewire.moaven.ordercheck', compact('havales'))->extends('layouts.master')->section('main');
    }
}
