<div id="content" class="content">
    <h1 style="font-size: 1.5rem">درخواست شماره {{$requestid}}</h1>
    <table class="blueTable">
        <thead>
        <tr style="background-color: #cacaca;color: black;">
            <th colspan="10">

                <div class="theaddiv" >
                    تائید معاون:{{$requestdetails->is_moaven? 'بله' : 'خیر'}}
                    <div>
                        تائید ذیحساب:{{$requestdetails->is_zihesab? 'بله' : 'خیر'}}
                    </div>
                    تاریخ درخواست: {{jdate($requestdetails->created_at)->format('%Y/%m/%e')}}
                </div>


            </th>
        </tr>
        <tr style="background-color: #494f54">
            <th >ردیف</th>
            <th >شماره کالا</th>
            <th> نام کالا</th>
            <th>نوع کالا</th>
            {{--            <th>تائید معاون</th>--}}
            {{--            <th>تائید دیحساب</th>--}}
            <th>مقدار درخواستی</th>
            @if($isconfirmed)
            <th> مقدار تائید</th>
            @endif
{{--            <th>تاریخ درخواست</th>--}}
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
                @if(!$isconfirmed)
                    <td><input type="number" step="0.01"
                               wire:model.live="requestnumber.{{ $req->id }}"
                               class="text">
                    </td>
                @else
                    <td>{{$req->request_number}}</td>
                    <td>{{$req->accepted_number}}</td>
                @endif

{{--                <td>{{jdate($req->created_at)->format('%Y/%m/%e')}}</td>--}}
                @if(!$isconfirmed)
                    <td>
                        <button class="deletebutton" style="margin: 10px"
                                wire:click="deleting({{$req->id}})"
                                wire:confirm="آیا از حذف مطمعنید؟">
                            <i class="fa">&#xf00d;</i></button>
                    </td>
                @endif
            </tr>
        @endforeach


        </tbody>

    </table>
    <div class="buttongroupdiv">
        @if(!$isconfirmed)

            <button
                class="nextbutton" wire:click="updaterequestkala"
                wire:confirm="آیا از ذخیره تغییرات مطمعنید"
            >ذخیره تغییرات
            </button>

        @endif
        <a href="/requests" wire:navigate>
            <button class="nextbutton"> درخواست ها</button>
        </a>
        {{--        <button--}}
        {{--            class="nextbutton" wire:click="print"--}}
        {{--        >پرینت--}}
        {{--        </button>--}}
    </div>
</div>

<x-livewire-alert::scripts/>
</div>

