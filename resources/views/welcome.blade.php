@extends('layouts.master')
@section('main')
    <style>.title {
            @if(auth()->user()->usertype_id==1)
            width: 100%;
            background-color: #1c7430;
            text-align: center;
            font-size: 1.5rem;

            @else
            display:none;
            @endif
        }</style>
    <div id="content" class="content">

        @if(auth()->user()->usertype_id==1)
            <div class="card" style="background-color: #eae8d4">
                <img src="img/users.png" alt="Avatar">
                <div class="container">
                    <h4><b>کاربران</b></h4>
                    <a href="/usersshow">
                        <span class="link"></span>
                    </a>
                </div>
            </div>
        @endif
        {{--        //residuser--}}
        @if(auth()->user()->usertype_id==2 || auth()->user()->usertype_id==1)
            <h1 class="title">مقام مجاز</h1>

            <div class="card" style="background-color: #eae8d4">
                <img src="img/requests.png" alt="Avatar">
                <div class="container">
                    <h4><b>لیست درخواست</b></h4>
                    <a href="/moaven/requests">
                        <span class="link"></span>
                        <span class="card-notification">
                        @php
                            echo \App\Models\Request::where('is_zihesab',1)->where('ismoaven_checked',0)->count();
                        @endphp
                        </span>
                    </a>

                </div>
            </div>
            <div class="card" style="background-color: rgba(86,114,90,0.85)">
                <img src="img/resids.png" alt="Avatar">
                <div class="container">
                    <h4><b>رسیدها</b></h4>
                    <a href="/moaven/receipts">
                        <span class="link"></span>
                        <span class="card-notification">
                       @php
                           echo \App\Models\Receipt::where('is_zihesab',1)->where('ismoaven_checked',0)->count();
                       @endphp
                        </span>
                    </a>
                </div>
            </div>
            <div class="card" style="background-color: rgba(160,154,132,0.85)">
                <img src="img/havale.png" alt="Avatar">
                <div class="container">
                    <h4><b>حواله ها</b></h4>
                    <a href="/moaven/orders">
                        <span class="link"></span>
                        <span class="card-notification">

                @php
                    echo \App\Models\Order::where('is_zihesab',1)->where('ismoaven_checked',0)->count();
                @endphp

            </span>
                    </a>
                </div>
            </div>
        @endif
        @if(auth()->user()->usertype_id==3 || auth()->user()->usertype_id==1)
            <h1 class="title">ذیحساب</h1>
            <div class="card" style="background-color: #eae8d4">
                <img src="img/requests.png" alt="Avatar">
                <div class="container">
                    <h4><b>لیست درخواست</b></h4>
                    <a href="/zihesab/requests">
                        <span class="link"></span>
                        <span class="card-notification">

                @php
                    echo \App\Models\Request::where('iszihesab_checked',0)->count();
                @endphp

            </span>
                    </a>
                </div>
            </div>
            <div class="card" style="background-color: rgba(86,114,90,0.85)">
                <img src="img/resids.png" alt="Avatar">
                <div class="container">
                    <h4><b>رسیدها</b></h4>
                    <a href="/zihesab/receipts">
                        <span class="link"></span>
                        <span class="card-notification">

                @php
                    echo \App\Models\Receipt::where('iszihesab_checked',0)->count();
                @endphp

            </span>
                    </a>
                </div>
            </div>
            <div class="card" style="background-color: rgba(160,154,132,0.85)">
                <img src="img/havale.png" alt="Avatar">
                <div class="container">
                    <h4><b>حواله ها</b></h4>
                    <a href="/zihesab/orders">
                        <span class="link"></span>
                        <span class="card-notification">

                @php
                    echo \App\Models\Order::where('iszihesab_checked',0)->count();
                @endphp

            </span>
                    </a>
                </div>
            </div>
        @endif
        @if(auth()->user()->usertype_id==4  || auth()->user()->usertype_id==1)
            <h1 class="title">انباردار</h1>
            <div class="card" style="background-color: #eae8d4">
                <img src="img/createresid.png" alt="Avatar">
                <div class="container">
                    <h4><b>ایجاد رسید</b></h4>
                    <a href="/residkalasearch">
                        <span class="link"></span>

                    </a>
                </div>
            </div>
            <div class="card" style="background-color: #cbeac2">
                <img src="img/resids.png" alt="Avatar">
                <div class="container">
                    <h4><b>رسید ها</b></h4>
                    <a href="/Receipts">
                        <span class="link"></span>
                        <span class="card-notification" title="رسید های بایگانی نشده">
                @php
                    echo \App\Models\Receipt::where('is_moaven',1)->where('is_archived',0)->count();
                @endphp

            </span>
                    </a>
                </div>
            </div>
            <div class="card" style="background-color: #9dd2ea">
                <img src="img/pishnevisresid.png" alt="Avatar">
                <div class="container">
                    <h4><b>پیش نویس رسید</b></h4>
                    <a href="/receiptdrafting">
                        <span class="link"></span>
                    </a>
                </div>
            </div>

            <div class="card" style="background-color: #8deab0">
                <img src="img/havale.png" alt="Avatar">
                <div class="container">
                    <h4><b>حواله ها(انباردار)</b></h4>
                    <a href="/orders">
                        <span class="link"></span>
                    </a>
                </div>
            </div>
                <div class="card" style="background-color: #8deab0">
                    <img src="img/kala.png" alt="Avatar">
                    <div class="container">
                        <h4><b>موجودی کالاها</b></h4>
                        <a href="/kalas">
                            <span class="link"></span>
                        </a>
                    </div>
                </div>
        @endif

        @if(auth()->user()->usertype_id==5 || auth()->user()->usertype_id==1)
            <h1 class="title">اموال دار</h1>
            <div class="card" style="background-color: #7bead7">
                <img src="img/createhavale.png" alt="Avatar">
                <div class="container">
                    <h4><b>ایجاد حواله</b></h4>
                    <a href="/amval/createhavale">
                        <span class="link"></span>
                    </a>
                </div>
            </div>
            <div class="card" style="background-color: #8deab0">

                <img src="img/havale.png" alt="Avatar">

                <div class="container">
                    <h4><b>حواله ها</b></h4>
                    <a href="/amval/orders">
                        <span class="link"></span>
                        <span class="card-notification">
                @php
                    echo \App\Models\Order::where('is_moaven',1)->where('is_archived',0)->count();
                @endphp

            </span>
                    </a>
                </div>

            </div>

{{--            test--}}

                <div class="card" style="background-color: #8deab0">
                    <img src="img/pishnevisresid.png" alt="Avatar">
                    <div class="container">
                        <h4><b>پیش نویس حواله</b></h4>
                        <a href="/amval/drafthavale?">
                            <span class="link"></span>
                        </a>

                    </div>
                </div>

{{--            test--}}
            <div class="card" style="background-color: rgba(129,188,191,0.85)">
                <img src="img/requests.png" alt="Avatar">
                <div class="container">
                    <h4><b>درخواست ها</b></h4>
                    <a href="amval/requests">
                        <span class="link"></span>
                        <span class="card-notification">
                @php

                    //     $missingRequestsCount = DB::table('orders')
                    //         ->leftJoin('requests', 'orders.request_id', '=', 'requests.id')
                    //         ->whereNull('requests.id')
                    //         ->count();
                    //     echo $missingRequestsCount;

                         $count = \App\Models\Request::where('is_moaven', 1)
                                    ->where('is_zihesab', 1)
                                    ->whereDoesntHave('order')
                                    ->count();
                         echo $count;
                @endphp


            </span>
                    </a>
                </div>
            </div>
        @endif
        @if(auth()->user()->usertype_id==6 || auth()->user()->usertype_id==1)
            <h1 class="title">کاربر درخواست کننده </h1>
            <div class="card" style="background-color: #b3d7ff">
                <img src="img/requests.png" alt="Avatar">
                <div class="container">
                    <h4><b>درخواست های من</b></h4>
                    <a href="/requests">
                        <span class="link"></span>
                    </a>
                </div>
            </div>
            <div class="card" style="background-color: #eac3cf">
                <img src="img/createrequest.png" alt="Avatar">
                <div class="container">
                    <h4><b>ایجاد درخواست</b></h4>
                    <a href="/kalasearch">
                        <span class="link"></span>
                    </a>
                </div>
            </div>

            <div class="card" style="background-color: #cebeea">
                <img src="img/pishnevisrequest.png" alt="Avatar">
                <div class="container">
                    <h4><b>پیش نویس درخواست</b></h4>
                    <a href="/drafting">
                        <span class="link"></span>
                    </a>
                </div>
            </div>
        @endif
        {{--            --}}
        {{--        <div class="card">--}}
        {{--            <img src="img/forklift_1198455.png" alt="Avatar" style="width:100%">--}}
        {{--            <div class="container">--}}
        {{--                <h4><b>آخرین رسید</b></h4>--}}
        {{--                <a href="resid.html">--}}
        {{--                    <span class="link"></span>--}}
        {{--                </a>--}}
        {{--            </div>--}}
        {{--        </div>--}}

        {{--        <div class="card">--}}
        {{--            <img src="img/stock_7775079.png" alt="Avatar" style="">--}}
        {{--            <div class="container">--}}
        {{--                <h4><b>گزارش موجودی</b></h4>--}}

        {{--            </div>--}}
        {{--        </div>--}}
        {{--        <div class="card">--}}
        {{--            <img src="img/inventory_4866986.png" alt="Avatar"  >--}}
        {{--            <div class="container">--}}
        {{--                <h4><b>ثبت رسید</b></h4>--}}

        {{--            </div>--}}
        {{--        </div>--}}

        {{--        <div class="card">--}}
        {{--            <img src="img/forklift_1198455.png" alt="Avatar" >--}}
        {{--            <div class="container">--}}
        {{--                <h4><b>آخرین رسید</b></h4>--}}

        {{--            </div>--}}
        {{--        </div>--}}

        {{--        <div class="card">--}}
        {{--            <img src="img/stock_7775079.png" alt="Avatar" >--}}
        {{--            <div class="container">--}}
        {{--                <h4><b>گزارش موجودی</b></h4>--}}

        {{--            </div>--}}
        {{--        </div>--}}

    </div>

@endsection
