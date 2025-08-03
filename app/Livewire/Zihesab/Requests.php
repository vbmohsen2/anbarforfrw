<?php

namespace App\Livewire\Zihesab;

use App\Http\Controllers\convertdate;
use App\Models\Request;
use App\Models\Requestkala;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class Requests extends Component
{

    use LivewireAlert;
    public $searchinrequestid,
        $searchinuserid,
        $searchismoaven,
        $searchiszihesab,
        $searchstartdate,
        $searchenddate,
        $searchinischecked;

    public $user_id;
    public $requestkalas;
//    public $page;
    public function mount(){

        if(Request::all()->count()==0){
            return redirect('Receipts')->with('success','رسیدی وجود ندارد');//todo redirect to better page
        }
        $this->requestkalas=new Requestkala();

//        $this->user_id=auth()->user()->id;
    }
//    #[Computed]
//    public function requests(){
//        $searchinrequestid=$this->searchinrequestid;
//        $paginatedData = Requestkala::where('requestid', 'like', '%' . $searchinrequestid . '%')
//        ->orderBy('requestid', 'desc')->paginate(60);
//        $items = $paginatedData->items();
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
//    }
    public function render()
    {

        $requests=Request::query();
        $requests->where('id', 'like', '%' . $this->searchinrequestid . '%')
            ->orderby('id','desc');
        if($this->searchismoaven!=null){
            $requests->
            where('is_moaven',$this->searchismoaven);
        }
        if($this->searchinischecked!=null)
        {
            $requests
                ->where('iszihesab_checked',$this->searchinischecked);
        }
        if($this->searchiszihesab!=null)
        {
            $requests
                ->where('is_zihesab',$this->searchiszihesab);
        }
        if ($this->searchstartdate != null) {

            $searchenddate= convertdate::converttogre($this->searchstartdate);

            $requests
                ->where('created_at','>=',$searchenddate);
        }
        if ($this->searchenddate != null) {

            $searchenddate= convertdate::converttogre($this->searchenddate);
            $requests->where('created_at','<=',$searchenddate);
        }
        if($this->searchinuserid!=null){
            $user=User::where('name','like','%'.$this->searchinuserid.'%')->get('id');

            $requests->wherein('user_id',$user);

        }


        $requests=$requests->paginate(20);
        return view('livewire.zihesab.requests',compact('requests'))->extends('layouts.master')->section('main');
    }
}
