<?php

namespace App\Livewire\Requestuser;

use App\Models\Draft;
use App\Models\Requestkala;
use App\Models\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Component;
use Jantinnerezo\LivewireAlert\LivewireAlert;


class Requests extends Component
{
//    public $requests;
use LivewireAlert;
    public $user_id;
    public $requestkalas;

    public function mount(){

        $this->user_id=auth()->user()->id;
        if(Request::where('user_id',$this->user_id)->count()==0){
            return redirect()->to('/kalasearch')->with('notresid','رسیدی تا بحال ثبت نشده است');
        }
        $this->requestkalas=new Requestkala();
//        config()->set('database.connections.mysql.strict', false);
//        $this->requests=Requestkala::where('user_id',$this->user_id)->paginate(20);


//        foreach($reqs as $r => $req) {
//            echo '<ul>';
//            echo '<li>' . $r . '</li>';
//
//            echo '<ul>';
//            foreach($req as $re) {
//                echo '<li>User Email: ' . $re . '</li>';
//            }
//            echo '</ul>';
//
//            echo '</ul>';
//        }


//        $this->requests
//        dd($this->requests[1]);
    }
//    #[Computed]
//    public function requests(){
//        $paginatedData = Requestkala::where('user_id',$this->user_id)->orderBy('requestid', 'desc')->paginate(5);
//
//        // Get the items from the paginated result
//        $items = $paginatedData->items();
//
//        // Group the data by 'requestid' in-memory
//        $groupedData = collect($items)->groupBy('requestid');
//
//        // Manually create a paginator for the grouped data
//        $paginator = new LengthAwarePaginator($groupedData,$paginatedData->total(),$paginatedData->perPage());
//        $paginator->setPageName('page');
//        $paginator->setPath(url()->current());
//        $paginator->appends(request()->query());
//        $paginator->currentPage($paginatedData->currentPage())  ;
//        $paginator->lastPage($paginatedData->lastPage()) ;
//        return $paginator;
//}
//    public function gotoPage($page)
//    {
//        // Handle pagination logic
//
//       $this->page = $page;
//    }
    public function render()
    {
        if(auth()){
            $success=session('success');
            if(isset($success)){
                $this->alert('success', $success,['position' => 'center']);
            }
        }
        $requests=Request::where('user_id',$this->user_id)->orderby('id','desc')->paginate(20);


        return view('livewire.requestuser.requests',compact('requests'))->extends('layouts.master')->section('main');
    }
}
