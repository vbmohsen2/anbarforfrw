<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Changepassword extends Component
{
    use LivewireAlert;

    public $user,$oldpassword,$password,$password_confirmation;
    public function mount()
    {
     $this->user=Auth::user();

    }
    public function passwordchange()
    {
        $this->validate([
            'oldpassword'=>'required',
            'password'=>'required|min:6|confirmed',
        ],
            [
                'password'=>'الزامی میباشد',
                'password.confirmed'=>'یکسان نمیباشد',
                'password.min'=>'تعداد کاراکتر باید بیشتر از 6 عدد باشد',
            ]
        );

        if (Hash::check($this->oldpassword, $this->user->password)) {
            $this->user->password = Hash::make($this->password);
            $this->user->update();
            $this->alert('success','آپدیت شد',['position'=>'center']);
        } else {
            $this->alert('success','رمز قبلی درست نمیباشد',['position'=>'center']);
        }

    }
    public function render()
    {
        return view('livewire.changepassword')->extends('layouts.master')->section('main');
    }
}
