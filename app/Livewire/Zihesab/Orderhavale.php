<?php

namespace App\Livewire\Zihesab;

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

    public function mount($order)
    {
        $this->orders = $order;
        $confirming = Order::where('id', $order)->firstOrFail();
        $confirming->iszihesab_checked=true;
        $confirming->update();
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


        $orderhavale = Havale::where('Orders_id', $order)->get();
        $this->order = $orderhavale;
        foreach ($orderhavale as $ord) {
            $this->numbers[$ord->id] = $ord->numbers;
            $this->description[$ord->id] = $ord->description;
            $this->price[$ord->id] = number_format($ord->price, 0, '.', ',');

        }
    }
    public function print(){
        return $this->redirect('/zihesab/havaleprint/'.$this->orders);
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
            $this->numbers[$index]=$oldvalue;
            // Handle the case where the new value exceeds the limit (e.g., show an error message)
            $this->alert('warning', ' موجودی این کالا :'.$inventoryLimit."میباشد"
                ,['position'=>'center']);        }
    }

    public function updatehavalee()
    {

        $this->orderdetails->is_zihesab = true;
        $this->orderdetails->zihesab_id = auth()->user()->id;
        $this->orderdetails->update();
        $this->alert('success', 'امضا شد', ['position' => 'bottom-start']);
        $this->isconfirmed = true;

    }

    public function render()
    {
        $havales = Havale::where('orders_id', $this->orders)->paginate(30);
        return view('livewire.zihesab.orderhavale', compact('havales'))->extends('layouts.master')->section('main');
    }
}
