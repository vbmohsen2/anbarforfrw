<div id="content" class="content">

    <h1 style="font-size: 1.5rem"></h1>
    <table class="blueTable">
        <thead>
        <tr style="background-color: #cacaca;color: black; ">
            <th colspan="12">
                <div style="padding-right: 10px;padding-left: 10px">
                    <p>حواله انبار</p>
                    <div class="theaddiv">
                        <div>
                            شماره حواله: {{$orderdetails->id}}
                        </div>

                                واحد:  {{\App\Models\User::where('id',$orderdetails->asker)->value('position')}}-
                               تحویل گیرنده: {{$orderdetails->delivery}}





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
                        تائید ذیحساب:{{$orderdetails->is_zihesab? 'بله' : 'خیر'}}
<div>شماره درخواست:{{$orderdetails->request_id}}</div>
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


                    <td>
                        {{$havale->description}}
                    </td>

                    <td>
                        {{$havale->numbers}}

                    </td>
                    <td>
                        {{number_format($havale->price, 0, '.', ',')}}
                    </td>

                <td>
                    {{$sum[$havale->id]=number_format($havale->numbers*intval(str_replace(',', '',$havale->price)))}}
                </td>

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

            <td colspan="6">
                <div style="padding: 5px">
                    {{ $havales->links('cpag.custom3') }}

                    {{--                    <div class="links"><a href="#">&laquo;</a> <a class="active"  href="#">1</a> <a href="#">2</a> <a href="#">3</a> <a href="#">4</a> <a href="#">&raquo;</a></div>--}}
                </div>
            </td>
            <td colspan="1" style="padding: 0; color: black;font-size: 0.8rem">
                @php
                    use NumberToWords\NumberToWords;
                @endphp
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
            >تائید و امضا
            </button>

        @endif
        <a href="/zihesab/orders"   wire:navigate>
            <button class="nextbutton">حواله ها</button>
        </a>
            <a href="/zihesab/havaleprint/{{$orderdetails->id}}" target="_blank">
                <button
                    class="nextbutton"
                    {{--            wire:click="print"--}}
                >پرینت
                </button>
            </a>

    </div>



    <x-livewire-alert::scripts/>

