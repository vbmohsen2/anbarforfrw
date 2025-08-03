<div id="mySidenav" class="sidenav">
    <img src="{{asset('img/FRW_Logo.png')}}" width="130px" style="padding-bottom: 50px">
    <!--        <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>-->

    <style>
        a{
            color: black;
        }
        a:visited{
            color: black;
        }
    </style>
    @if(auth()->user()->usertype_id==4 || auth()->user()->usertype_id==1){{--        residuser--}}

    <a href="/residkalasearch">
        <i class="fas fa-warehouse"></i>
        ایجاد رسید
    </a>
    <a href="/receiptdrafting">
        <i class="fas fa-hourglass-half"></i>
        پیش نویس رسید
    </a>
    <a href="/Receipts">
        <i class="fas fa-receipt"></i>
        رسید ها
    </a>
    <a href="/orders">
        <i class="fas fa-money-check"></i>

        @if(auth()->user()->usertype_id==1)
            (انباردار)
        @endif
            حواله ها
    </a>
    <a href="/kalas">
        <i class="fas fa-receipt"></i>
        کالاها
    </a>
    @endif

    @if(auth()->user()->usertype_id==5 || auth()->user()->usertype_id==1){{--    havale user--}}

    <a href="/amval/createhavale">
        <i class="fab fa-first-order"></i>
        ایجاد حواله
    </a>
    <a href="/amval/drafthavale">
        <i class="fas fa-hourglass-half"></i>
        پیش نویس حواله
    </a>

    <a href="/amval/orders">
        <i class="fas fa-money-check"></i>
        حواله ها
    </a>
    <a href="/amval/requests">
        <i class="fas fa-poll-h"></i>
        درخواست ها
    </a>
    @endif
    @if(auth()->user()->usertype_id==2 || auth()->user()->usertype_id==1){{--        moaven--}}

    <a href="/moaven/requests">
        <i class="fas fa-poll-h"></i>
        لیست درخواست
    </a>
    <a href="/moaven/receipts">
        <i class="fas fa-receipt"></i>
        رسید
    </a>
    <a href="/moaven/orders">
        <i class="fas fa-receipt"></i>
        حواله
    </a>
    @endif
    @if(auth()->user()->usertype_id==3 || auth()->user()->usertype_id==1){{--        zihesab--}}

        <a href="/zihesab/requests">
            <i class="fas fa-poll-h"></i>
             لیست درخواست
        </a>
    <a href="/zihesab/receipts">
        <i class="fas fa-poll-h"></i>
        رسید
    </a>
    <a href="/zihesab/orders">
        <i class="fas fa-poll-h"></i>
        حواله
    </a>

    @endif
    @if(auth()->user()->isuser() )
        <a href="/kalasearch">
            <i class="far fa-file"></i>
            درخواست کالا
        </a>
        <a href="/drafting">
            <i class="fas fa-hourglass-half"></i>
            پیش نویس
        </a>
        <a href="/requests">
            <i class="fas fa-poll-h"></i>
            درخواست ها
        </a>
    @endif

</div>
