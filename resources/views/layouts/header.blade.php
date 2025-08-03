<div class="header">

    <div class="topnav">
        <a class="exit" href="/logout">&nbsp;خروج<i class="fa fa-power-off"></i>

        </a>

        <div class="dropdown topnav">
            <button class="dropbtn topnav">
                <i class="	fa fa-user-circle-o"></i>
                @auth()
                {{auth()->user()->name}}
                @endauth
                <i class="fa fa-caret-down"></i>
            </button>

            <div class="dropdown-content">
                <p>
                    {{auth()->user()->usertype->type}}</p>
                <a href="/changpassword">تغییر رمز</a>
                <a href="/logout">خروج</a>
            </div>
        </div>

{{--        @if(auth()->user()->usertype->id!=6)--}}
{{--            @if(auth()->user()->usertype->id==2)--}}
{{--        <a href="#" title="درخواست های مشاهده نشده" class="notification">--}}
{{--            <i class="fas fa-poll-h"></i>--}}
{{--            <span class="badge">--}}

{{--                @php--}}
{{--                echo \App\Models\Request::where('ismoaven_checked',0)->count();--}}
{{--                @endphp--}}

{{--            </span>--}}
{{--        </a>--}}
{{--                <a href="#" title="رسیدهای مشاهده نشده" class="notification">--}}
{{--                    <i class="fas fas fa-receipt"></i>--}}
{{--                    <span class="badge">--}}

{{--                @php--}}
{{--                    echo \App\Models\Receipt::where('ismoaven_checked',0)->count();--}}
{{--                @endphp--}}

{{--            </span>--}}
{{--                </a>--}}
{{--                <a href="#" title="حواله های مشاهده نشده" class="notification">--}}
{{--                    <i class="fab fa-first-order"></i>--}}
{{--                    <span class="badge">--}}

{{--                @php--}}
{{--                    echo \App\Models\Order::where('ismoaven_checked',0)->count();--}}
{{--                @endphp--}}

{{--            </span>--}}
{{--                </a>--}}


{{--            @endif--}}

{{--        zihesab--}}
{{--                @if(auth()->user()->usertype->id==3)--}}


{{--                    <a href="#" title="درخواست های مشاهده نشده" class="notification">--}}
{{--                        <i class="fas fa-poll-h"></i>--}}
{{--                        <span class="badge">--}}

{{--                @php--}}
{{--                    echo \App\Models\Request::where('iszihesab_checked',0)->count();--}}
{{--                @endphp--}}

{{--            </span>--}}
{{--                    </a>--}}
{{--                    <a href="#" title="رسیدهای مشاهده نشده" class="notification">--}}
{{--                        <i class="fas fas fa-receipt"></i>--}}
{{--                        <span class="badge">--}}

{{--                @php--}}
{{--                    echo \App\Models\Receipt::where('iszihesab_checked',0)->count();--}}
{{--                @endphp--}}

{{--            </span>--}}
{{--                    </a>--}}
{{--                    <a href="#" title="حواله های مشاهده نشده" class="notification">--}}
{{--                        <i class="fab fa-first-order"></i>--}}
{{--                        <span class="badge">--}}

{{--                @php--}}
{{--                    echo \App\Models\Order::where('iszihesab_checked',0)->count();--}}
{{--                @endphp--}}

{{--            </span>--}}
{{--                    </a>--}}

{{--                @endif--}}

{{--                @if(auth()->user()->usertype->id==4)--}}


{{--                    <a href="#" title="رسید های بایگانی نشده" class="notification">--}}
{{--                        <i class="fas fas fa-receipt"></i>--}}
{{--                        <span class="badge">--}}
{{--                @php--}}
{{--                    echo \App\Models\Receipt::where('is_archived',0)->count();--}}
{{--                @endphp--}}

{{--            </span>--}}
{{--                    </a>--}}

{{--                @endif--}}
{{--                @if(auth()->user()->usertype->id==5)--}}
{{--اموال دار--}}

{{--                    <a href="#" title="درخواست ها" class="notification">--}}
{{--                        <i class="fas fa-poll-h"></i>--}}
{{--                        <span class="badge">--}}
{{--                @php--}}

{{--//     $missingRequestsCount = DB::table('orders')--}}
{{--//         ->leftJoin('requests', 'orders.request_id', '=', 'requests.id')--}}
{{--//         ->whereNull('requests.id')--}}
{{--//         ->count();--}}
{{--//     echo $missingRequestsCount;--}}

{{--     $count = \App\Models\Request::where('is_moaven', 1)--}}
{{--                ->where('is_zihesab', 1)--}}
{{--                ->whereDoesntHave('order')--}}
{{--                ->count();--}}
{{--     echo $count;--}}
{{--                @endphp--}}


{{--            </span>--}}
{{--                    </a>--}}
{{--                    <a href="#" title="حواله های های بایگانی نشده" class="notification">--}}
{{--                        <i class="fab fa-first-order"></i>--}}
{{--                        <span class="badge">--}}
{{--                @php--}}
{{--                    echo \App\Models\Order::where('is_archived',0)->count();--}}
{{--                @endphp--}}

{{--            </span>--}}
{{--                    </a>--}}

{{--                @endif--}}
{{--        @endif--}}
        <div class="search-container">
            <div id="slidebtn">
                <button class="sildebtn"  onclick="openNav()">&#9776</button>
            </div>

            <div id="slidebtn">
                <button class="sildebtn"   onclick="location.href = '/';">&#127968;</button>
            </div>

        </div>

    </div>
</div>
