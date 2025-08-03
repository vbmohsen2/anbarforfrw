<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithFileUploads;

class CreateUser extends Component
{
    use WithFileUploads;
    use LivewireAlert;
//    protected $rules=['signature' => 'file|mimes:png,jpg|max:500|required'];
//    protected $messages=['signature' => 'فایل باید png یا jpg باشد',
//        'signature.max'=>'حجم فایل باید کمتر از 500 کیلو بایت باشد',
//        'signature.required'=>'امضا در این نوع کاربر اجباری میباشد'];
    public $username,$name,$password,$password_confirmation,$position,$email,$signature,$usertype;

    public function mount()
    {
    $this->email=fake()->unique()->email;
    $this->usertype=6;
    }
    public function save()
    {
        if($this->usertype!='6'){

            $this->validate(['username'=>'required|unique:users',
                'name'=>'required',
                'password'=>'required|confirmed',
                'password_confirmation'=>"required",
                'email'=>'email|required|unique:users',
                'position'=>'required',
                'signature' => 'file|mimes:png,jpg|max:500|required',
                ],
                ['username'=>'الزامی میباشد',
                    'username.unique'=>'تکراری میباشد',
                    'name'=>'الزامی میباشد',
                    'password'=>'الزامی میباشد',
                    'password.confirmed'=>'یکسان نمیباشد',
                    'email'=>'الزامی میباشد',
                    'email.unique'=>'تکراری میباشد',
                    'position'=>'الزامی میباشد',
                    'signature' => 'فایل باید png یا jpg باشد',
                'signature.max'=>'حجم فایل باید کمتر از 500 کیلو بایت باشد',
                ]);
            $newuser=new User();
            $newuser->username=$this->username;
            $newuser->name=$this->name;
            $newuser->password=Hash::make($this->password);
            $newuser->email=$this->email;
            $newuser->position=$this->position;
            $newuser->usertype_id=$this->usertype;
            $newuser->save();
            $this->signature->storeAS('signatures',$newuser->id.'.png');
            return redirect('/usersshow')->with('newuser','کاربر جدید ثبت شد');

        }
        else{
            $this->validate([
                'username'=>'required|unique:users',
                'name'=>'required',
                'password'=>'required|confirmed',
                'password_confirmation'=>"required",
                'email'=>'email|required|unique:users',
                'position'=>'required',

            ],
                ['username'=>'الزامی میباشد',
                    'username.unique'=>'تکراری میباشد',
                    'name'=>'الزامی میباشد',
                    'password'=>'الزامی میباشد',
                    'password.confirmed'=>'یکسان نمیباشد',
                    'email'=>'الزامی میباشد',
                    'email.unique'=>'تکراری میباشد',
                    'position'=>'الزامی میباشد',

                ]);
            $newuser=new User();
            $newuser->username=$this->username;
            $newuser->name=$this->name;
            $newuser->password=Hash::make($this->password);
            $newuser->email=$this->email;
            $newuser->position=$this->position;
            $newuser->usertype_id=$this->usertype;
            $newuser->save();
//            $this->signature->storeAS('signatures',$newuser->id.'.png');
            return redirect('/usersshow')->with('newuser','کاربر جدید ثبت شد');
        }

//        $this->validate();

    }


    public function render()
    {

        return view('livewire.admin.create-user')->extends('layouts.master')->section('main');
    }
}
