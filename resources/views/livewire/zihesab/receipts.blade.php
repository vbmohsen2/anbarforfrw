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
                <h1>لیست رسیدها</h1>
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
                        <label for="ismoaven" style="margin: 0 5px">تائید ذیحساب:</label>
                        <select wire:model.change="searchiszihesab" id="">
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
                        <label  style="margin: 0 5px">مشاهده شده</label>
                        <select wire:model.change="searchinischecked" id="">
                            <option value="">هردو</option>
                            <option value="1">بله</option>
                            <option value="0">خیر</option>
                        </select>
                    </div>
                </div>

            </th>
        </tr>
        <tr style="background-color: #00a0d2">
            <th style="">شماره رسید
                &nbsp;&nbsp;

            </th>
            <th>کالاهای رسید شده</th>
            {{--            <th>تحویل دهنده</th>--}}
            <th>معاون</th>
            <th>ذیحساب</th>
            <th>تاریخ</th>
            <th>جزئیات</th>
            <th>حذف</th>


        </tr>
        </thead>
        <tfoot>
        <tr>
            <td colspan="6">
                <div style="padding: 5px">
                    {{--                    {{ $receiptss->links('cpag.custom4') }}--}}


                    {{--                    <div class="links"><a href="#">&laquo;</a> <a class="active"  href="#">1</a> <a href="#">2</a> <a href="#">3</a> <a href="#">4</a> <a href="#">&raquo;</a></div>--}}
                </div>
            </td>
        </tr>
        </tfoot>
        <tbody>


        @foreach($receiptss as $key=>$receipt)
            <tr @if(!$receipt->iszihesab_checked) class="checked" @endif>
                <td>{{$receipt->id}}</td>
                <td>
                    @foreach($resids->where('receipt_id',$receipt->id)->take(3)->get() as  $resid)
                        @if($loop->index<3)
                            {{$resid->kala->name}},
                        @endif
                    @endforeach
                    ...
                </td>
                {{--                <td>{{$receipt->delivery}}</td>--}}
                <td>{{$receipt->is_moaven? 'بله' : 'خیر'}}</td>
                <td>{{$receipt->is_zihesab? 'بله' : 'خیر'}}</td>
                <td>{{jdate($receipt->created_at)->format('%Y/%m/%e')}}</td>
                <td><a wire:navigate href="/zihesab/Receipt/{{$receipt->id}}">جزئیات</a></td>
                <td>
                    @if($receipt->is_moaven==0 && $receipt->is_zihesab==0)
                        <button class="deletebutton" style="margin: 10px"
                                wire:click="deleting({{$receipt->id}})"
                                wire:confirm="آیا از حذف مطمعنید؟">
                            <i class="fa">&#xf00d;</i></button>
                    @else

                    @endif
                </td>


                {{--                <td>--}}

                {{--                    <input type="number" step="0.01"--}}

                {{--                           wire:model.live="requestnumber.{{ $kala->id }}"--}}
                {{--                           name="" class="text" value="">--}}
                {{--                </td>--}}
                {{--                <td>--}}
                {{--                    <input type="text" step="0.01"--}}

                {{--                           wire:model.live="price.{{ $kala->id }}"--}}
                {{--                           name="" class="text"--}}
                {{--                           x-data--}}
                {{--                           x-init="function() {--}}
                {{--           $refs.input.addEventListener('input', function() {--}}
                {{--               var value = parseFloat($refs.input.value.replace(/,/g, ''));--}}
                {{--               $refs.input.value = value.toLocaleString('en-US');--}}
                {{--           });--}}
                {{--       }"--}}
                {{--                           x-ref="input"--}}
                {{--                    >--}}
                {{--                </td>--}}
                {{--                <td>--}}
                {{--                    <button class="deletebutton" style="margin: 10px"--}}
                {{--                            wire:click="deleting({{$kala->id}})">--}}

                {{--                        <i class="fa">&#xf00d;</i></button>--}}
                {{--                </td>--}}
                {{--                <td>--}}
                {{--                    <div>--}}

                {{--                        <button class="addbutton"--}}
                {{--                                wire:click="addtodraft({{$kala->id}},{{$requestnumber[$kala->id]?? ""}})">--}}
                {{--                            <i class="fa fa-cart-plus"></i></button>--}}

                {{--                    </div>--}}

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

