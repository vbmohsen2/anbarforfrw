<?php

namespace App\Livewire\Amval;

use App\Models\Kala;
use App\Models\Order;
use App\Models\OrderDraft;
use App\Models\OrderHavale;
use http\Client\Curl\User;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Drafthavale extends Component
{

    use LivewireAlert;

    protected $rules = [
        'requestnumber.*' => 'required | not_in:0',
        'asker'=>'required',
        'delivery'=>'required'
    ];
    protected $messages=[
        'requestnumber.*.required' => 'مقدار نباید خالی باشد',
        'requestnumber.*.not_in' => 'مقدار نباید صفر باشد',
        'asker'=>'نباید خالی باشد',
        'delivery'=>'نباید خالی باشد'
    ];

    public $requestnumber = [];
    public $price=[];
    public $description=[];
    public $user_id;
    public $delivery;
    public $date;
    public $asker;
    public $user;
    public $kala;
    public $tempdrafts;
    public function mount(){
        $this->user_id= auth()->user()->id;

//        $this->drafts=Draft::all();
        $draftss = OrderDraft::all();
        $this->tempdrafts = $draftss;
        foreach ($draftss as $draft) {
            $this->requestnumber[$draft->id] = $draft->numbers;
            $this->description[$draft->id]=$draft->description;
//            $this->price[$draft->id]=number_format($draft->price, 0, '.', ',');
            $this->price[$draft->id]=Kala::where('id',$draft->kala_id)->first()->price;
        }
        $this->asker=$draftss[0]->asker;
        $this->user=\App\Models\User::where('is_active',true)->get();
    }
    public function save(){
//echo intval($this->price[1012808]);
        foreach ($this->tempdrafts as $tdraft){
            if($tdraft->kala->inventory<$this->requestnumber[$tdraft->id])
            {
                $this->alert('success',' موجودی کالای '.$tdraft->kala->name.'از مقدار وارد شده کمتر است', ['position' => 'bottom-start']);
                return;
            }
        }
        $this->validate();
        $orderid = Order::max('id') + 1;

        $order=new Order();
        if ($orderid == 1) {
            $orderid = 1000;
        }

        $order->id=$orderid;
        $order->user_id=$this->user_id;
        $order->asker=$this->asker;
        $order->delivery=$this->delivery;
        $order->request_id=$this->tempdrafts[0]->request_id;
        $order->save();
        foreach ($this->tempdrafts as $tdraft) {
            $orderhavale = new OrderHavale();
            $orderhavale->orders_id = $orderid;
            $orderhavale->kala_id = $tdraft->kala_id;
            $orderhavale->numbers = $this->requestnumber[$tdraft->id];
            $orderhavale->description=$this->description[$tdraft->id];
            $orderhavale->price=intval(str_replace(',', '',$this->price[$tdraft->id]));
            $orderhavale->save();

            OrderDraft::where('id', $tdraft->id)->delete();

        }
        return redirect()->to('/amval/orders');
    }
    public function deleting($draftid)
    {
        $orderfordelete= OrderDraft::where('id', $draftid)->delete();
        if($orderfordelete){

            $this->alert('success','با موفقیت حذف شد',['position' => 'bottom-start']);

        }
        else {
            $this->alert('info', 'مشکلی در حذف به وجود آمد', ['position' => 'bottom-start']);
        }
    }
    public function isdraft()
    {
        return OrderDraft::all()->count();
    }

    public function render()
    {

        //todo
//        if ($this->isdraft() == 0) {
//
//            return view('livewire.amval.createhavale')->extends('layouts.master')->section('main');
//        }
        if(auth()){
            $success=session('success');
            if(isset($success)){
                $this->alert('success', $success,['position' => 'center']);
            }
        }
        $drafts = OrderDraft::paginate(20);
        return view('livewire.amval.drafthavale', compact('drafts'))->extends('layouts.master')->section('main');
    }
}
