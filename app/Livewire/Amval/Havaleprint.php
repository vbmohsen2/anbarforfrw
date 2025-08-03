<?php

namespace App\Livewire\Amval;

use App\Models\Order;
use App\Models\OrderHavale as Havales;
use Livewire\Component;

class Havaleprint extends Component
{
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
        $this->orderdetails = $confirming;
        $this->deilvery = $confirming->delivery;
        $this->user = \App\Models\User::where('is_active', true)->get();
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
    }
    public function render()
    {
        $havales = Havales::where('orders_id', $this->orders)->get();
        return view('livewire.amval.havaleprint', compact('havales'))->extends('layouts.print')->section('main');
    }
}
