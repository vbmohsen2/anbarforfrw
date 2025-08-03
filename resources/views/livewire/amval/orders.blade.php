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


    <table class="blueTable">

        <tr style="background-color: #cacaca;color: black;">
            <th colspan="20">
                <h1>لیست حواله</h1>
                <div class="theaddiv">
                    <div class="theaddiv">
                        <label for="searchinreciepid">جستجو در شماره رسید: </label>
                        <input type="text" name="searchinreciepid" autocomplete="off"
                               wire:model.live="searchid"
                        >
                    </div>
                    <div>
                        <label for="ismoaven" style="margin: 0 5px">تائید معاون:</label>
                        <select name="" wire:model.change="searchismoaven" id="">
                            <option value="">هردو</option>
                            <option value="1">بله</option>
                            <option value="0">خیر</option>
                        </select>
                    </div>
                    <div>
                        <label for="iszihesab" style="margin: 0 5px">تائید ذیحساب:</label>
                        <select name="" wire:model.change="searchiszihesab" id="">
                            <option value="">هردو</option>
                            <option value="1">بله</option>
                            <option value="0">خیر</option>
                        </select>
                    </div>
                    <div>
                        <label for="iszihesab" style="margin: 0 5px">بایگانی</label>
                        <select name="" wire:model.change="isarchive" id="">
                            <option selected value="0">خیر</option>
                            <option value="1">بله</option>
                            <option value="">هردو</option>
                        </select>
                    </div>
                    {{--                    <div>--}}
                    {{--                        <label for="ismoaven" style="margin: 0 5px">تائید ذیحساب:</label>--}}
                    {{--                        <select wire:model.change="searchiszihesab" id="">--}}
                    {{--                            <option value="">هردو</option>--}}
                    {{--                            <option value="1">بله</option>--}}
                    {{--                            <option value="0">خیر</option>--}}
                    {{--                        </select>--}}
                    {{--                    </div>--}}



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
{{--                    <div>--}}
{{--                        <label  style="margin: 0 5px">مشاهده شده</label>--}}
{{--                        <select wire:model.change="searchinischecked" id="">--}}
{{--                            <option value="">هردو</option>--}}
{{--                            <option value="1">بله</option>--}}
{{--                            <option value="0">خیر</option>--}}
{{--                        </select>--}}
{{--                    </div>--}}
                    <div>
                        <label  style="margin: 0 5px">شماره درخواست</label>
                        <input type="text" name="searchinreciepid" autocomplete="off"
                               wire:model.live="searchrequestid"
                        >
                    </div>
                </div>

            </th>
        </tr>
        <tr style="background-color: #00a0d2">
            <th style="">شماره حواله
                &nbsp;&nbsp;

            </th>
            <th>کالاهای رسید شده</th>
            <th>واحد</th>
            <th>شماره درخواست</th>
            {{--            <th>تحویل دهنده</th>--}}
            <th>معاون</th>
            <th>ذیحساب</th>
            <th>تاریخ</th>
            <th>بایگانی</th>
            <th>جزئیات</th>



        </tr>
        </thead>
        <tfoot>
        <tr>
            <td colspan="6">
                <div style="padding: 5px">
                                        {{ $orderss->links('cpag.custom3') }}


                    {{--                    <div class="links"><a href="#">&laquo;</a> <a class="active"  href="#">1</a> <a href="#">2</a> <a href="#">3</a> <a href="#">4</a> <a href="#">&raquo;</a></div>--}}
                </div>
            </td>
        </tr>
        </tfoot>
        <tbody>


        @foreach($orderss as $key=>$order)
            <tr>
                <td>{{$order->id}}</td>
                <td>
                    @foreach($orders->where('orders_id',$order->id)->take(3)->get() as  $resid)
                        @if($loop->index<3)
                            {{$resid->kala->name}},
                        @endif
                    @endforeach
                    ...
                </td>
                <td>{{\App\Models\User::where('id',$order->asker)->value('position')}}</td>
                <td>{{$order->request_id}}</td>
                <td>{{$order->is_moaven? 'بله' : 'خیر'}}</td>
                <td>{{$order->is_zihesab? 'بله' : 'خیر'}}</td>
                <td>{{jdate($order->created_at)->format('%Y/%m/%e')}}</td>
                <td>{{$order->is_archived? 'بله' : 'خیر'}}</td>
                <td><a wire:navigate href="/amval/order/{{$order->id}}">جزئیات</a></td>
                {{--                <td>--}}
                {{--                    @if($order->is_moaven==0 && $order->is_zihesab==0)--}}
                {{--                        <button class="deletebutton" style="margin: 10px"--}}
                {{--                                wire:click="deleting({{$order->id}})"--}}
                {{--                                wire:confirm="آیا از حذف مطمعنید؟">--}}
                {{--                            <i class="fa">&#xf00d;</i></button>--}}
                {{--                    @else--}}

                {{--                    @endif--}}
                {{--                </td>--}}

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
    {{--        <form--}}
    {{--            action="/receiptdrafting"--}}
    {{--        >--}}
    {{--            <button @if(($this->isdraft()==0))--}}
    {{--                        disabled--}}
    {{--                    @endif--}}
    {{--                    class="nextbutton">پیش نویس</button>--}}
    {{--        </form>--}}
    {{--    </div>--}}

    <x-livewire-alert::scripts/>
</div>

