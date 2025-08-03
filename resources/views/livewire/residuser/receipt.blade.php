<div id="content" class="content">

    <h1 style="font-size: 1.5rem"></h1>
    <table class="blueTable">
        <thead>
        <tr style="background-color: #cacaca;color: black; ">
            <th colspan="20">
                    <p>رسید انبار</p>
                <div class="theaddiv">
                    <div class="theaddiv">
                        @if(!$isconfirmed)
                            تحویل دهنده:<input type="text"
                                   required
                                   wire:model.live="deilvery"
                            >
                            @error('delivery') <span style="color: red">{{ $message }}</span> @enderror</div>

                        @else
                            تحویل دهنده: {{$receiptdetails->delivery}}
                </div>
                        @endif

                        شماره رسید: {{$receiptdetails->id}}
                </div>

                    <div class="theaddiv">

                            <div>تحویل گیرنده :{{$receiptdetails->user->name}}</div>


                        <div class="theaddiv">
                            <div class="theaddiv">
                            تائید معاون:{{$receiptdetails->is_moaven? 'بله' : 'خیر'}}
                           <p></p> تائید ذیحساب:{{$receiptdetails->is_zihesab? 'بله' : 'خیر'}}

                        </div>

                    </div>
                        تاریخ رسید: {{jdate($receiptdetails->created_at)->format('%Y/%m/%e')}}
                    </div>

            </th>
        </tr>
        <tr style="background-color: #00a0d2">
            <th style="">ردیف</th>
            <th style="">شماره کالا</th>
            <th> نام کالا</th>
            <th>نوع کالا</th>
            <th> توضیحات</th>
            <th>تعداد</th>
            <th>قیمت (ریال)</th>
            <th>قیمت کل(ريال)</th>
            @if(!$isconfirmed)
                <th>حذف</th>
            @endif
        </tr>
        </thead>

        <tbody>
        @foreach($resids as $resid)
            <tr wire:key="{{$resid->id}}">
                <td>{{$loop->iteration}}</td>
                <td>{{$resid->kala_id}}</td>
                <td>{{$resid->kala->name}}</td>
                <td>{{$resid->kala->kalatype->type}}</td>
                @if(!$isconfirmed)
                    <td>
                        <input type="text" step="0.01"
                               wire:model.live="description.{{ $resid->id }}"
                               class="text">
                    </td>
                    <td>

                        <input type="number" step="0.01"
                               wire:model.live="numbers.{{ $resid->id }}"
                               class="text">

                    </td>
                    <td>
                        <input type="text" step="0.001" required
                               wire:model.live="price.{{$resid->id}}"
                               class="text"
                               x-data
                               x-init="function() {
    $refs.input.addEventListener('input', function() {
        if ($refs.input.value) {
            var value = parseFloat($refs.input.value.replace(/,/g, ''));
            $refs.input.value = value.toLocaleString('en-US');
        } else {
            $refs.input.value = '';
        }
    });
}"  x-ref="input">
                    </td>
                @else
                    <td>
                        {{$resid->description}}
                    </td>
                    <td>
                        {{$resid->numbers}}
                    </td>
                    <td>
                        {{number_format($resid->price, 0, '.', ',')}}
                    </td>
                @endif
                <td>
                    {{$sum[$resid->id]=number_format($numbers[$resid->id]*intval(str_replace(',', '',$price[$resid->id])))}}
                </td>
                @if(!$isconfirmed)
                    <td>

                        <button class="deletebutton" style="margin: 10px"
                                wire:click="deleting({{$resid->id}})"
                                wire:confirm="آیا از حذف مطمعنید؟">
                            <i class="fa">&#xf00d;</i></button>

                    </td>
                @endif
            </tr>
        @endforeach

        @php
            $sumWithoutSeparators = array_map(function ($value) {
                return intval(str_replace(',', '', $value));
            }, $sum);

            $totalSum = array_sum($sumWithoutSeparators);

            // Format the total sum with thousands separator
            $formattedTotalSum = number_format($totalSum);
        @endphp
        </tbody>
        <tfoot>
        <tr>

            <td colspan="6">
                <div style="padding: 5px">
                    {{ $resids->links('cpag.custom3') }}

                    {{--                    <div class="links"><a href="#">&laquo;</a> <a class="active"  href="#">1</a> <a href="#">2</a> <a href="#">3</a> <a href="#">4</a> <a href="#">&raquo;</a></div>--}}
                </div>
            </td>

            <td colspan="1" style="padding: 0; color: black;font-size: 0.8rem">
{{--                @php--}}
{{--                    use NumberToWords\NumberToWords;--}}
{{--                @endphp--}}
                {{  NumberToWords::transformNumber('fa', $totalSum)}} ريال


            </td>
            <td colspan="1" style="color: black;font-size: 1.1rem">
                جمع: {{ $formattedTotalSum }}
            </td>

        </tr>
        </tfoot>



    </table>

    <div class="buttongroupdiv">
        @if(!$isconfirmed)

            <button
                class="nextbutton" wire:click="updateresid"
                wire:confirm="آیا از ذخیره تغییرات مطمعنید"
            >ذخیره تغییرات
            </button>
        @elseif($isconfirmed)
            <button
                class="nextbutton" wire:click="archive"
                wire:confirm="آیا از بایگانی کردن این رسید مطمعنید؟"
            >بایگانی
            </button>
        @endif

        <a href="/Receipts" wire:navigate>
            <button class="nextbutton"> رسید ها</button>
        </a>

            <a href="/ReceiptPrint/{{$receiptdetails->id}}" target="_blank">
                        <button
                            class="nextbutton"
{{--                            wire:click="print"--}}
                        >پرینت
                        </button>
            </a>
    </div>
@if(!$isconfirmed)
<div id="content" class="content">
    <h1 style="font-size: 1.5rem">اضافه کردن کالا</h1>
    <table class="blueTable">
        <thead>
        <tr>
            <th style="">شماره کالا</th>
            <th>جستجو در نام کالا:
                &nbsp;&nbsp;
                <input type="text" autocomplete="off" placeholder="جستجو در نام کالا" wire:model.live="search"
                       name="search">
            </th>
            <th>نوع</th>
            <th>مقدار</th>
            <th>قیمت هر واحد</th>
            <th>اضافه</th>

        </tr>
        </thead>
{{--        <tfoot>--}}
{{--        <tr>--}}
{{--            <td colspan="6">--}}
{{--                <div style="padding: 5px">--}}
{{--                    {{ $kalas->links('cpag.custom3') }}--}}

{{--                    --}}{{--                    <div class="links"><a href="#">&laquo;</a> <a class="active"  href="#">1</a> <a href="#">2</a> <a href="#">3</a> <a href="#">4</a> <a href="#">&raquo;</a></div>--}}
{{--                </div>--}}
{{--            </td>--}}
{{--        </tr>--}}
{{--        </tfoot>--}}
        <tbody>
        @foreach($kalas as $key=>$kala)
            <tr wire:key="{{$kala->id}}">
                <td>{{$kala->id}}</td>
                <td>{{$kala->name}}</td>
                <td>{{$kala->kalatype->type}}</td>
                <td>
                    <input type="number" step="0.01"
                           wire:model.live="requestnumberinkala.{{ $kala->id }}"
                           name="" class="text" value="">
                </td>
                <td>
                    <input type="text" step="0.001" required
                           wire:model.live="priceinkala.{{$kala->id}}"
                           class="text"
                           x-data
                           x-init="function() {
    $refs.input.addEventListener('input', function() {
        if ($refs.input.value) {
            var value = parseFloat($refs.input.value.replace(/,/g, ''));
            $refs.input.value = value.toLocaleString('en-US');
        } else {
            $refs.input.value = '';
        }
    });
}"  x-ref="input">

                </td>
                <td>
                    <div>

                        <button class="addbutton"
                                wire:click="addtodraft({{$kala->id}},{{$requestnumberinkala[$kala->id]?? ""}})">
                            <i class="fa fa-cart-plus"></i></button>

                    </div>

                </td>
{{--                <td>--}}
{{--                    <button class="deletebutton" style="margin: 10px"--}}
{{--                            wire:click="deleting({{$kala->id}})">--}}

{{--                        <i class="fa">&#xf00d;</i></button>--}}
{{--                </td>--}}

            </tr>

        @endforeach


        </tbody>

    </table>
    <div class="buttongroupdiv">

        @if($showaddkalaform)

            <div  style="position: fixed;top: 200px;display: flex;flex-direction: column;justify-content: space-between;
        border-color: black;padding: 20px; box-shadow: 0 4px 8px 0 rgba(0,0,0,0.2);
        background-color: #93a098; width:30%;height: 300px">
                <div style="text-align: center">ثبت کالای جدید</div>
                <div>
                    <label for="kalaname">نام کالا:</label>
                    <input id="kalaname" wire:model.live.debounce.1000ms="search" autocomplete="off" type="text"/>
                </div>
                <div>
                    <label for="kalatype">نوع کالا:</label>
                    <select id="kalatype" wire:model.change="kalatype">
                        @foreach(\App\Models\Kalatype::all() as $type)
                            <option value="{{$type->id}}">{{$type->type}}</option>
                        @endforeach
                    </select>
                </div>
                <div style="text-align: center">
                    <button wire:click="savekala">ثبت کالا</button>
                    <button wire:click="$toggle('showaddkalaform')">انصراف</button>
                </div>
            </div>
        @endif

{{--        <a href="/receiptdrafting" wire:navigate>--}}
{{--            <button class="nextbutton" @if(($this->isdraft()==0))--}}
{{--                disabled--}}
{{--                @endif>--}}
{{--                پیش نویس</button>--}}
{{--        </a>--}}

        @if($kalas->count()==0)
            <button wire:click="$toggle('showaddkalaform')"
                    class="nextbutton"> اضافه کردن کالا </button>
        @endif



    </div>

    @endif

</div>



<x-livewire-alert::scripts/>

