<div id="content" class="content">
    <h1 style="font-size: 1.5rem">درخواست شماره {{$requestid}}</h1>
    <table class="blueTable">
        <thead>
        <tr style="background-color: #cacaca;color: black;">
            <th colspan="10">

                <div class="theaddiv">
                    تائید معاون:{{$requestdetails->is_moaven? 'بله' : 'خیر'}}
                    <div>
                        تائید ذیحساب:{{$requestdetails->is_zihesab? 'بله' : 'خیر'}}
                    </div>
                    تاریخ درخواست: {{jdate($requestdetails->created_at)->format('%Y/%m/%e')}}
                </div>


            </th>
        </tr>
        <tr style="background-color: #494f54">
            <th>ردیف</th>
            <th>شماره کالا</th>
            <th> نام کالا</th>
            <th>نوع کالا</th>
            <th>مقدار</th>
            <th>موجودی انبار</th>
        </tr>
        </thead>
        <tfoot>
        <tr>
            <td colspan="6">
                <div style="padding: 5px">
                    {{ $request->links('cpag.custom3') }}

                    {{--                    <div class="links"><a href="#">&laquo;</a> <a class="active"  href="#">1</a> <a href="#">2</a> <a href="#">3</a> <a href="#">4</a> <a href="#">&raquo;</a></div>--}}
                </div>
            </td>
        </tr>
        </tfoot>
        <tbody>
        @foreach($request as $req)
            <tr wire:key="{{$req->id}}">
                <td>{{$loop->iteration}}</td>
                <td>{{$req->kala_id}}</td>
                <td>{{$req->kala->name}}</td>
                <td>{{$req->kala->kalatype->type}}</td>
                <td>{{$req->accepted_number}}</td>
                @if($req->accepted_number>$req->kala->inventory)
                <td style="background-color:red;font-weight: bolder">{{$req->kala->inventory}}</td>
                @else
                    <td>{{$req->kala->inventory}}</td>
                @endif
            </tr>
        @endforeach


        </tbody>

    </table>

    <div class="buttongroupdiv">

        @if(\App\Models\Order::where('request_id',$requestdetails->id)->count()==0)
        <button

            class="nextbutton" wire:click="converttohavale"
            wire:confirm="آیا از تبدیل درخواست به حواله مطمعن هستید؟"
        >تبدیل به حواله
        </button>
        @endif

        <a href="/amval/requests" wire:navigate>
            <button class="nextbutton"> درخواست ها</button>

        </a>
        {{--        <button--}}
        {{--            class="nextbutton" wire:click="print"--}}
        {{--        >پرینت--}}
        {{--        </button>--}}
    </div>
</div>

<x-livewire-alert::scripts/>


