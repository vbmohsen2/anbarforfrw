<div id="content" class="content">


    <script type="text/javascript">
        $(document).ready(function () {
            $('.start-date').persianDatepicker({
                observer: true,
                initialValueType: 'persian',
                format: 'YYYY/MM/DD',
                initialValue: false,
                autoClose: true,
                onSelect: function(unix){
                @this.set('searchstartdate', new persianDate(unix).format('YYYY/MM/DD'), true);
                }
            });
        });
        $(document).ready(function () {
            $('.end-date').persianDatepicker({
                observer: true,
                initialValueType: 'persian',
                format: 'YYYY/MM/DD',
                initialValue: false,
                autoClose: true,
                onSelect: function(unix){
                @this.set('searchenddate', new persianDate(unix).format('YYYY/MM/DD'), true);
                }
            });
        });

    </script>
    <div id="content" class="content">
        <h1 style="font-size: 1.5rem">لیست درخواست ها</h1>


        <table class="blueTable">
            <thead>
            <tr style="background-color: #cacaca;color: black;">
                <th colspan="10">
                    <h1>لیست رسیدها</h1>
                    <div class="theaddiv">
                        <div class="theaddiv">
                            <label for="searchinreciepid">شماره درخواست: </label>
                            <input type="text" name="searchinreciepid" autocomplete="off"
                                   wire:model.live="searchinrequestid"
                            >
                        </div>
                        <div>
                            <label for="ismoaven" style="margin: 0 5px">امضاشده:</label>
                            <select name="" wire:model.change="searchismoaven" id="">
                                <option value="">هردو</option>
                                <option value="1">بله</option>
                                <option value="0">خیر</option>
                            </select>
                        </div>
{{--                        <div>--}}
{{--                            <label for="iszihesab" style="margin: 0 5px">تائید ذیحساب:</label>--}}
{{--                            <select wire:model.change="searchiszihesab" id="">--}}
{{--                                <option value="">هردو</option>--}}
{{--                                <option value="1">بله</option>--}}
{{--                                <option value="0">خیر</option>--}}
{{--                            </select>--}}
{{--                        </div>--}}
                        <div>
                            <label  style="margin: 0 5px">مشاهده شده</label>
                            <select wire:model.change="searchinischecked" id="">
                                <option value="">هردو</option>
                                <option value="1">بله</option>
                                <option value="0">خیر</option>
                            </select>
                        </div>



                    </div>
                    <div class="theaddiv" style="margin-top:20px;justify-content: space-evenly ">
                        <div>
                            <label for="searchinreciepid">از تاریخ: </label>
                            <input type="text"  autocomplete="off"
                                   wire:model.live="searchstartdate"
                                   class="start-date"
                            >
                        </div>
                        <div>
                            <label for="searchinreciepid">تا تاریخ: </label>
                            <input type="text"  autocomplete="off"
                                   wire:model.blur="searchenddate"
                                   class="end-date"
                            >
                        </div>
                        <div>
                            <label >درخواست کننده:</label>
                            <input type="text"  autocomplete="off"
                                   wire:model.live="searchinuserid"

                            >
                        </div>
                    </div>

                </th>
            </tr>
            <tr style="background-color: #00a0d2">

                <th style="">شماره درخواست</th>
                <th>تعدادی از کالاهای درخواستی</th>
                <th>درخواست کننده</th>
                <th>تائید معاون</th>
{{--                <th>تائید ذیحساب</th>--}}
                <th>تاریخ</th>

            </tr>
            </thead>
            <tfoot>


            <tr>
                <td colspan="6">
                    <div style="padding: 5px">
                        {{--                    @dd($requests)--}}
                        {{ $requests->links('cpag.custom4') }}


                        {{--                    <div class="links"><a href="#">&laq uo;</a> <a class="active"  href="#">1</a> <a href="#">2</a> <a href="#">3</a> <a href="#">4</a> <a href="#">&raquo;</a></div>--}}
                    </div>
                </td>
            </tr>
            </tfoot>
            <tbody>
            @foreach($requests as $key=>$request)

                <tr @if(!$request->ismoaven_checked) class="checked" @endif>
                    <td>{{$request->id}}</td>
                    <td>
                        @foreach($requestkalas->where('request_id',$request->id)->take(3)->get() as $req)

                            @if($loop->index<5)
                                {{$req->kala->name}},
                            @endif

                        @endforeach
                        ...
                    </td>
                    <td>{{$request->user->name}}</td>
                    <td>{{$request->is_moaven? 'بله' : 'خیر'}}</td>

{{--                    <td>{{$request->is_zihesab? 'بله' : 'خیر'}}</td>--}}
                    <td>{{jdate($request->created_at)->format('Y/m/d')}}</td>
                    <td><a href="/moaven/request/{{$request->id}}" wire:navigate>جزئیات</a></td>

                </tr>

            @endforeach
            </tbody>

        </table>
        {{--    <div style="--}}
        {{--    display: flex;--}}
        {{--    width: 100%;--}}
        {{--    justify-content: end;--}}
        {{--    margin-top: 1.5rem;--}}

        {{--">--}}
        {{--        <form action="/drafting">--}}
        {{--            <button class="nextbutton"> مرحله بعدی</button>--}}
        {{--        </form>--}}
        {{--    </div>--}}
        {{--    {{$this->searchinrequestid}}--}}
        <x-livewire-alert::scripts/>
    </div>

