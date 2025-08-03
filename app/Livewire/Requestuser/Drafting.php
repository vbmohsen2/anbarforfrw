<?php

namespace App\Livewire\Requestuser;

use App\Models\Draft;
use App\Models\Request as RequestAlias;
use App\Models\Requestkala;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class Drafting extends Component
{

    use WithPagination;
    use LivewireAlert;

    protected $rules = [
        'requestnumber.*' => 'required | not_in:0',

    ];
    protected $messages=[
        'requestnumber.*.required' => 'مقدار نباید خالی باشد',
        'requestnumber.*.not_in' => 'مقدار نباید صفر باشد',


    ];


    public $requestnumber = [];
    public $user_id ;

    public $date;
    public $tempdrafts;

    public function mount()
    {
        $this->user_id=auth()->user()->id;
//        $this->drafts=Draft::all();
        $draftss = Draft::where('user_id', $this->user_id)->get();
        $this->tempdrafts = $draftss;
        foreach ($draftss as $draft) {
            $this->requestnumber[$draft->id] = $draft->request_number;
        }
    }

    public function save()
    {
        $this->validate();
        $requestid = RequestAlias::max('id') + 1;
        if ($requestid == 1) {
            $requestid = 1000;
        }
        $requests=new RequestAlias();
        $requests->id=$requestid;
        $requests->user_id=$this->user_id;
        $requests->save();
        foreach ($this->tempdrafts as $tdraft) {
            $requestkala = new Requestkala();
            $requestkala->kala_id = $tdraft->kala_id;
            $requestkala->request_id = $requestid;
            $requestkala->request_number = $this->requestnumber[$tdraft->id];

            $requestkala->save();
            Draft::where('user_id', $this->user_id)->where('id', $tdraft->id)->delete();


        }
        return redirect()->to('/requests');
    }

    public function deleting($draftid)
    {
        Draft::where('user_id', $this->user_id)->where('id', $draftid)->delete();
    }

    public function isdraft()
    {
        return Draft::where('user_id', $this->user_id)->count();
    }


    public function render()
    {

        if ($this->isdraft() == 0) {

            return view('livewire.requestuser.drafting')->extends('layouts.master')->section('main');
        }
        if(auth()){
            $success=session('success');
            if(isset($success)){
                $this->alert('success', $success,['position' => 'center']);
            }
        }
        $drafts = Draft::where('user_id', $this->user_id)->paginate(20);

        return view('livewire.requestuser.drafting', compact('drafts'))->extends('layouts.master')->section('main');
    }
}
