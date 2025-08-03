<div id="content" class="content">

    <h1 style="font-size: 1.5rem"></h1>
    <table class="blueTable">
        <thead>
        <tr style="background-color: #cacaca;color: black; ">
            <th colspan="12">
                <div>
                    <p>حواله انبار</p>
                    <div class="theaddiv">

                        @if(!$isconfirmed)
                            <div>
                                <label for="asker">واحد:</label>
                                <select name="asker"  required wire:model.change="asker"  id="" >
                                    <option value=""></option>
                                    @foreach($user as $us)
                                        <option value="{{$us->id}}">{{$us->position}}</option>
                                    @endforeach
                                </select>
                                @error('asker') <span style="color: red">{{ $message }}</span> @enderror

                            </div>

                            <div >
                            تحویل گیرنده:
                                <input type="text"
                                       required
                                       wire:model.live="deilvery"
                                >
                                @error('deilvery') <span style="color: red">{{ $message }}</span> @enderror

                            </div>
                            @else
                            <div>
                            واحد: {{\App\Models\User::where('id',$orderdetails->asker)->value('position')}}
                                <p>تحویل گیرنده: {{$orderdetails->delivery}}</p>

                            </div>
                        @endif


<div>
                        شماره حواله: {{$orderdetails->id}}
</div>
                    </div>
                    <div class="theaddiv">
                        <div class="theaddiv">
                            تحویل دهنده :{{$orderdetails->user->name}}</div>
                              تاریخ حواله: {{jdate($orderdetails->created_at)->format('%Y/%m/%e')}}
                    </div>

                    <div class="theaddiv">
                        <div class="theaddiv">

                            تائید معاون:{{$orderdetails->is_moaven? 'بله' : 'خیر'}}


                        </div>
                        <div>
                             تائید ذیحساب:{{$orderdetails->is_zihesab? 'بله' : 'خیر'}}
                        </div>
                        @if($orderdetails->request_id)
                        شماره درخواست: {{$orderdetails->request_id}}@endif
                    </div>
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
            @if(!$isconfirmed)
            <th>موجودی</th>
            @endif
            <th>قیمت (ریال)</th>
            <th>قیمت کل(ريال)</th>
            {{--            @if(!$isconfirmed)--}}
            {{--                <th>حذف</th>--}}
            {{--            @endif--}}
        </tr>
        </thead>

        <tbody>
        @foreach($havales as $havale)
            <tr wire:key="{{$havale->id}}">
                <td>{{$loop->iteration}}</td>
                <td>{{$havale->kala_id}}</td>
                <td>{{$havale->kala->name}}</td>
                <td>{{$havale->kala->kalatype->type}}</td>
                @if(!$isconfirmed)

                    <td>
                        <input type="text" step="0.01"
                               wire:model.live="description.{{ $havale->id }}"
                               class="text">
                    </td>
                    <td>
                        <input type="number" step="0.01"
                               wire:model.live="numbers.{{ $havale->id }}"
                               wire:change="updateNumber('{{ $havale->id }}',
                               {{$havale->kala_id}},
                               {{$havale->numbers}}
                               , $event.target.value)"
                               class="text">
                        @error('numbers.'.$havale->id) <span style="color: red">{{ $message }}</span> @enderror
                    </td>
                    <td>{{$havale->kala->inventory}}</td>
                    <td>
                        {{number_format($havale->price, 0, '.', ',')}}
                    </td>

                @else
                    <td>
                        {{$havale->description}}
                    </td>

                    <td>
                        {{$havale->numbers}}

                    </td>
                    <td>
                        {{number_format($havale->price, 0, '.', ',')}}
                    </td>
                @endif
                <td>
                    {{$sum[$havale->id]=number_format($havale->numbers*intval(str_replace(',', '',$havale->price)))}}
                </td>
                @if(!$isconfirmed)
                    <td>
                        <button class="deletebutton" style="margin: 10px"
                                wire:click="deleting({{$havale->id}})"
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
        <tfoot>
        <tr>

            <td @if(!$isconfirmed) colspan="5" @else colspan="4" @endif >
                <div style="padding: 5px">
                    {{ $havales->links('cpag.custom5') }}

                    {{--                    <div class="links"><a href="#">&laquo;</a> <a class="active"  href="#">1</a> <a href="#">2</a> <a href="#">3</a> <a href="#">4</a> <a href="#">&raquo;</a></div>--}}
                </div>
            </td>
            <td colspan="4" style="padding: 0; color: black;font-size: 0.8rem">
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
        </tbody>


    </table>

    <div class="buttongroupdiv">
        @if(!$isconfirmed)
            <button
                class="nextbutton" wire:click="updatehavalee"
                wire:confirm="آیا از ذخیره تغییرات مطمعنید"
            >ذخیه تغییرات
            </button>
        @elseif($isconfirmed)
            <button
                class="nextbutton" wire:click="archive"
                wire:confirm="آیا از بایگانی کردن این رسید مطمعنید؟"
            >بایگانی
            </button>
        @endif
        <a href="/amval/orders"  wire:navigate>
            <button class="nextbutton">حواله ها</button>
        </a>
            <a href="/amval/havaleprint/{{$orderdetails->id}}" target="_blank">
        <button
            class="nextbutton"
{{--            wire:click="print"--}}
        >پرینت
        </button>
            </a>
    </div>

@if(!$isconfirmed)
    <div >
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
                <th>تعداد موجود</th>
                <th>قیمت هر واحد</th>
                <th>اضافه</th>

            </tr>
            </thead>
            <tfoot>
            <tr>
                <td colspan="6">
                    <div style="padding: 5px">
{{--                        {{ $kalas->links('cpag.custom3') }}--}}

                        {{--                    <div class="links"><a href="#">&laquo;</a> <a class="active"  href="#">1</a> <a href="#">2</a> <a href="#">3</a> <a href="#">4</a> <a href="#">&raquo;</a></div>--}}
                    </div>
                </td>
            </tr>
            </tfoot>
            <tbody>
            @foreach($kalas as $key=>$kala)
                <tr wire:key="{{$kala->id}}">
                    <td>{{$kala->id}}</td>
                    <td>{{$kala->name}}</td>
                    <td>{{$kala->kalatype->type}}</td>
                    <td>
                        <input type="number" step="0.01"
                               wire:model.live="requestnumber.{{ $kala->id }}"
                               name="" class="text" value="">
                    </td>
                    <td>{{$kala->inventory}}</td>
                    <td>
                        {{number_format($kala->price)}}
                    </td>

                    <td>
                        <div>

                            <button class="addbutton"
                                    wire:click="addtoorder({{$kala->id}},{{$requestnumber[$kala->id]?? ""}})">
                                <i class="fa fa-cart-plus"></i></button>

                        </div>

                    </td>


                </tr>

            @endforeach


            </tbody>

        </table>

    </div>

    @endif

    <x-livewire-alert::scripts/>

</div>
