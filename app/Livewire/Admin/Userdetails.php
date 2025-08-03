<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;
use function Laravel\Prompts\alert;
use function PHPUnit\Framework\isNull;


class Userdetails extends Component
{
    use WithFileUploads;
    use LivewireAlert;
    public $showchangepassword=false;
    public $user;
    public $username,$name,$password,$password_confirmation,$position,$email,$signature,$usertype,$is_active;
    public function mount($userid)
    {
        $this->user=User::where('id',$userid)->firstorfail();
        $user=$this->user;
        $this->username=$user->username;
        $this->name=$user->name;
        $this->position=$user->position;
        $this->email=$user->email;
        $this->usertype=$user->usertype_id;
        $this->is_active=$user->is_active;


    }
    public function save()
    {

        if($this->usertype!='6'){

            $this->validate([
                'username' => ['required', Rule::unique('users')->ignore($this->user->id)],
                'name'=>'required',
//                'password'=>'required|confirmed',
//                'password_confirmation'=>"required",

                'email' => ['email', Rule::unique('users')->ignore($this->user->id)],
                'position'=>'required',
                'signature'=>[Rule::requiredIf(!isNull($this->signature)),'max:512']
            ],
                ['username'=>'الزامی میباشد',
                    'username.unique'=>'تکراری میباشد',
                    'name'=>'الزامی میباشد',
//                    'password'=>'الزامی میباشد',
//                    'password.confirmed'=>'یکسان نمیباشد',
                    'email'=>'الزامی میباشد',
                    'email.unique'=>'تکراری میباشد',
                    'position'=>'الزامی میباشد',
                    'signature' => 'فایل باید png یا jpg باشد',
                    'signature.max'=>'حجم فایل باید کمتر از 500 کیلو بایت باشد',
                ]);

//            $this->user->username=$this->username;
            $this->user->name=$this->name;
//            $this->user->password=Hash::make($this->password);
            $this->user->email=$this->email;
            $this->user->position=$this->position;
            $this->user->usertype_id=$this->usertype;
            $this->user->is_active=$this->is_active;
            $this->user->update();
            if($this->signature) {

                Storage::move('signatures/'.$this->user->id.'.png','signatures/'.$this->user->id.'-old.png');
                $this->signature->storeAS('signatures',$this->user->id.'.png');
            }
//            return $this->redirect(request()->header('Referer'))->with('updated',"آپدیت شد");
            return redirect('/userdetails/'.$this->user->id)->with('updated', 'آپدیت شد');


        }
        else {
            $this->validate([
                'username' => ['required', Rule::unique('users')->ignore($this->user->id)],
                'name'=>'required',
//                'password'=>'required|confirmed',
//                'password_confirmation'=>"required",

                'email' => ['email', Rule::unique('users')->ignore($this->user->id)],
                'position'=>'required',
//                'signature'=>[Rule::requiredIf(!isNull($this->signature)),'max:512']
            ],
                ['username' => 'الزامی میباشد',
                    'username.unique' => 'تکراری میباشد',
                    'name' => 'الزامی میباشد',
//                    'password'=>'الزامی میباشد',
//                    'password.confirmed'=>'یکسان نمیباشد',
                    'email' => 'الزامی میباشد',
                    'email.unique' => 'تکراری میباشد',
                    'position' => 'الزامی میباشد',

                ]);
//
            $this->user->name=$this->name;
            $this->user->email=$this->email;
            $this->user->position=$this->position;
            $this->user->usertype_id=$this->usertype;
            $this->user->update();
            $this->alert('success','آپدیت شد');
        }


    }
    public function render()
    {
        if(session('updated')){
            $this->alert('success','آپدیت شد',['position'=>'center']);
        }
        return view('livewire.admin.userdetails')->extends('layouts.master')->section('main');
    }
}
