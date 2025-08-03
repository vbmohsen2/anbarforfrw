<?php

namespace App\Livewire\Requestuser;

use App\Models\Draft;
use App\Models\Kala;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class KalaSearch extends Component
{

    use WithPagination;
    use LivewireAlert;


    public $search;
    public $allkalas;
    public $requestnumber = [];
    public $user_id = 1;
    public $date;

    public function mount($search='')
    {
        $this->user_id=auth()->user()->id;
        $this->search=$search;

        $this->allkalas = Kala::all();
        $drafts = Draft::where('user_id', $this->user_id)->get();
        foreach ($drafts as $draft) {
            $this->requestnumber[$draft->kala_id] = $draft->request_number;
        }

    }


    public function addtodraft($keyy,$requestedvalue=0)
    {

        $draftt = new Draft();
        $draftt=$draftt::where('user_id', $this->user_id)->where('kala_id', $keyy)->first();

        if ($draftt) {
            if($draftt->request_number==$requestedvalue){
                $this->alert('info','رکورد تکراری');
                return;

            }
            else{
                $this->alert('info','رکورد غیر تکراری');
                $draftt->request_number=$requestedvalue;
                $draftt->save();
                return;
            }
        }

        if (isset($this->requestnumber[$keyy])) {
            $draft = new Draft();
            $draft->kala_id = $keyy;
            $draft->user_id = $this->user_id;

            $draft->request_number = $this->requestnumber[$keyy];
//            $draftt->status=0;
            $draft->save();
            $this->alert('info', '  کالای' .Kala::where('id', $keyy)->first()->name.' اضافه شد ',['position' => 'bottom-start']);

        }


//        foreach ($this->requestnumber as $key => $value) {
//            dump("Input $key: $value");
//
//        }
//        dd($this->requestnumber[0]);
//        dd($key);

    }

    public function deleting($kalaid){


        if(Draft::where('user_id', $this->user_id)->where('kala_id', $kalaid)->delete()){
        unset($this->requestnumber[$kalaid]);
//        $drafts = Draft::where('user_id', $this->user_id)->get();
//        foreach ($drafts as $draft) {
//            $this->requestnumber[$draft->kala_id] = $draft->request_number;
//        }
//        return redirect()->to('/kalasearch/'.$this->search);
        }
//       if($resultofdelete){
//           $this->alert('info', '  کالای' .Kala::where('id', $kalaid)->first()->name.' حذف شد ',['position' => 'bottom-start']);
//       }
//        $this->dispatch('refreshrequestnumber');
//        $this->reset('requestnumber');


    }
    public function isdraft(){
        return Draft::where('user_id', $this->user_id)->count();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {


//        $request_number=$this->request_number;
        $search = $this->search;

        if ($search) {
            $kalas = kala::where('name', 'like', '%' . $search . '%')->paginate(10);
        } else {
            $kalas = kala::paginate(10);
        }

        $notresid=session('notresid');
        if(isset($notresid)){
            $this->alert('success', $notresid,['position' => 'center']);
        }

        return view('livewire.requestuser.kala-search', compact('kalas'))
            ->extends('layouts.master')->section('main');
    }
}
