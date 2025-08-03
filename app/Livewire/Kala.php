<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;

class Kala extends Component
{

    use WithPagination;
    public $allkalas;
    public $search;
    public $paginate;
    public function mount()
    {
        $this->allkalas = \App\Models\Kala::all();
    }


    public function render()
    {
        $search = $this->search;
        if ($search) {
            $kalas = \App\Models\Kala::where('name', 'like', '%' . $search . '%')->paginate($this->paginate);
        } else {
            $kalas = \App\Models\Kala::paginate($this->paginate);
        }
        return view('livewire.kala',compact('kalas'))
            ->extends('layouts.master')->section('main');
    }
}
