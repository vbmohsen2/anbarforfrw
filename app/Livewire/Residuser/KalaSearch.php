<?php

namespace App\Livewire\Residuser;

use App\Models\Draft;
use App\Models\Kala;
use App\Models\ReceiptDraft;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;
use NumberToWords\NumberToWords;
use function PHPUnit\Framework\isEmpty;
use function PHPUnit\Framework\isNull;

class KalaSearch extends Component
{
    use WithPagination;
    use LivewireAlert;


    public $search;
    public $allkalas;
    public $requestnumber = [];
    public $price = [];
    public $user_id;
    public $date;
    public $kalaname,$kalatype=1;
    public $showaddkalaform=false;
//    protected $listeners = ['delete' => '$refresh'];
    public function mount($search='')
    {
        $this->user_id=auth()->user()->id;
        $this->search=$search;

        $this->allkalas = Kala::all();
        $receiptdrafts= ReceiptDraft::all();
        foreach ($receiptdrafts as $draft) {
            $this->requestnumber[$draft->kala_id] = $draft->numbers;
            $this->price[$draft->kala_id]=number_format($draft->price, 0, '.', ',');
        }

    }


    public function addtodraft($keyy,$requestedvalue=0)
    {

        if($requestedvalue==0){
            $this->alert('success','تعداد نباید خالی',['position' => 'bottom-start']);
            return;
        }
//        dd($keyy." ".$requestedvalue." ".$price);
//        dd(intval($price)));

        if(!isset($this->price[$keyy])){

            return;
        }
        $price=intval(str_replace(',', '',$this->price[$keyy]));
        $receiptdraftt = new ReceiptDraft();
        $receiptdraftt=$receiptdraftt::where('user_id', $this->user_id)->where('kala_id', $keyy)->first();

        if ($receiptdraftt) {
            if($receiptdraftt->numbers==$requestedvalue && $receiptdraftt->price==$price){
                $this->alert('info','رکورد تکراری');
                return;
            }
            else{
                $receiptdraftt->numbers=$requestedvalue;
                $receiptdraftt->price=$price;
                $receiptdraftt->save();
                $this->alert('info','تغییرات اعمال شد');
                return;
            }
        }

        if (isset($this->requestnumber[$keyy])&&isset($this->price[$keyy])) {
            $receiptdraft = new ReceiptDraft();
            $receiptdraft->kala_id = $keyy;
            $receiptdraft->user_id = $this->user_id;
//            $receiptdraft->delivery="قدرتی";//todo
            $receiptdraft->numbers = $this->requestnumber[$keyy];
            $receiptdraft->price = intval(str_replace(',', '',$this->price[$keyy]));
//            $draftt->status=0;
            $receiptdraft->save();
            $this->alert('info',Kala::where('id', $keyy)->first()->name.' اضافه شد ',['position' => 'bottom-start']);

        }


//        foreach ($this->requestnumber as $key => $value) {
//            dump("Input $key: $value");
//
//        }
//        dd($this->requestnumber[0]);
//        dd($key);

    }

    public function deleting($kalaid)
    {


        if (Draft::where('user_id', $this->user_id)->where('kala_id', $kalaid)->delete()) {
            unset($this->requestnumber[$kalaid]);


        }
    }
    public function isdraft(){
        return ReceiptDraft::where('user_id', $this->user_id)->count();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function savekala()
    {
        $newkala=new Kala();
        $newkala->name=$this->search;
        $newkala->kalatype_id=$this->kalatype;
        $newkala->save();
        $this->showaddkalaform=false;
        $this->alert('success','کالای جدید ثبت شد',['position' => 'center']);

    }
    public function render()
    {
        $search = $this->search;
        if ($search) {
            $kalas = kala::where('name', 'like', '%' . $search . '%')->paginate(10);
        } else {
            $kalas = kala::paginate(10);
        }


        return view('livewire.residuser.kala-search' ,compact('kalas'))
            ->extends('layouts.master')->section('main');
    }
}
