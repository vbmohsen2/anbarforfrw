<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use function PHPUnit\Framework\isNull;

class Passwordchange extends Component

{
    use LivewireAlert;

    public $user,$password,$password_confirmation;
    public function mount($userid){
        $this->user=User::where('id',$userid)->firstorfail();
}
        public function passwordchange()
        {

            $this->validate([
                'password'=>'required|confirmed',
            ],
                [
                    'password'=>'الزامی میباشد',
                    'password.confirmed'=>'یکسان نمیباشد',
                ]
            );
            $this->user->password = Hash::make($this->password);
            $this->user->update();
            $this->alert('success','آپدیت شد',['position'=>'center']);

        }
    public function render()
    {
        return view('livewire.admin.passwordchange')->extends('layouts.master')->section('main');
    }
}
