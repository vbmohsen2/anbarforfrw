<?php

namespace App\Http\Controllers;

use App\Models\Requestkala;
use Illuminate\Http\Request;

class RequestKalaController extends Controller
{
    public function index(){
        return view('requestuser.index',[
            'requestuser'=>Requestkala::paginate(10)
        ]);
    }
}
