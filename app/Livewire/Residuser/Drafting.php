<?php

namespace App\Livewire\Residuser;

use App\Models\Receipt;
use App\Models\ReceiptDraft;
use App\Models\Resid;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;
use NumberToWords\NumberToWords;

class Drafting extends Component
{

    use WithPagination;
    use LivewireAlert;

    protected $rules = [
        'requestnumber.*' => 'required | not_in:0',
        'price.*'=>'required | not_in:0',
        'delivery'=>'required'
    ];
    protected $messages=[
        'requestnumber.*.required' => 'مقدار نباید خالی باشد',
        'requestnumber.*.not_in' => 'مقدار نباید صفر باشد',
        'price.*.required' => 'مقدار نباید خالی باشد',
        'price.*.not_in' => 'مقدار نباید صفر باشد',
        'delivery'=>'مقدار نباید خالی باشد'
    ];

    public $requestnumber = [];
    public $price=[];
    public $description=[];
    public $user_id;
    public $delivery;
    public $date;
    public $tempdrafts;
    public function mount(){
        $this->user_id=auth()->user()->id;
//        $this->drafts=Draft::all();
        $draftss = ReceiptDraft::where('user_id', $this->user_id)->get();
        $this->tempdrafts = $draftss;
        foreach ($draftss as $draft) {
            $this->requestnumber[$draft->id] = $draft->numbers;
            $this->description[$draft->id]=$draft->description;
            $this->price[$draft->id]=number_format($draft->price, 0, '.', ',');

        }
    }
    public function save(){
//echo intval($this->price[1012808]);

        $this->validate();
        $recipttid = Receipt::max('id') + 1;

        $receipt=new Receipt();
        if ($recipttid == 1) {
            $recipttid = 1000;
        }

        $receipt->id=$recipttid;
        $receipt->user_id=$this->user_id;
        $receipt->delivery=$this->delivery;
        $receipt->save();
        foreach ($this->tempdrafts as $tdraft) {
            $resid = new Resid();
            $resid->receipt_id = $recipttid;
            $resid->kala_id = $tdraft->kala_id;
            $resid->numbers = $this->requestnumber[$tdraft->id];
            $resid->description=$this->description[$tdraft->id];
            $resid->price=intval(str_replace(',', '',$this->price[$tdraft->id]));
            $resid->save();

//            $receiptdraft->request_number = $this->requestnumber[$tdraft->id];
////            $requestkala->accepted_number=0;
//            $receiptdraft->save();
            ReceiptDraft::where('user_id', $this->user_id)->where('id', $tdraft->id)->delete();
//
//
        }
        return redirect()->to('/Receipts');
    }
    public function deleting($draftid)
    {
       $receiptfordelete= ReceiptDraft::where('id', $draftid)->delete();
        if($receiptfordelete){

            $this->alert('success','با موفقیت حذف شد',['position' => 'bottom-start']);

        }
        else {
            $this->alert('info', 'مشکلی در حذف به وجود آمد', ['position' => 'bottom-start']);
        }
    }
    public function isdraft()
    {
        return ReceiptDraft::where('user_id', $this->user_id)->count();
    }

    public function render()
    {
        if ($this->isdraft() == 0) {

            return view('livewire.residuser.drafting')->extends('layouts.master')->section('main');
        }
        if(auth()){
            $success=session('success');
            if(isset($success)){
                $this->alert('success', $success,['position' => 'center']);
            }
        }
        $drafts = ReceiptDraft::where('user_id', $this->user_id)->paginate(20);

        return view('livewire.residuser.drafting', compact('drafts'))->extends('layouts.master')->section('main');
    }
}
