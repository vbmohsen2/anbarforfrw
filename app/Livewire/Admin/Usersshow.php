<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Livewire\Component;

class Usersshow extends Component
{
    public $paginate=10;
    public function render()
    {
        $users=User::paginate($this->paginate);
        return view('livewire.admin.usersshow',compact('users'))->extends('layouts.master')->section('main');
    }
}
