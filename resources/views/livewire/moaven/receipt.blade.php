<div id="content" class="content">

    <h1 style="font-size: 1.5rem"></h1>
    <table class="blueTable">
        <thead>
        <tr style="background-color: #cacaca;color: black; ">
            <th colspan="9">
                <div>
                    <p>رسید انبار</p>
                    <div class="theaddiv">
                        <div class="theaddiv">
                            تحویل دهنده: {{$receiptdetails->delivery}}</div>
                        شماره رسید: {{$receiptdetails->id}}
                    </div>
                    <div class="theaddiv">
                        <div class="theaddiv">
                            تحویل گیرنده :{{$receiptdetails->user->name}}</div>
                        تاریخ رسید: {{jdate($receiptdetails->created_at)->format('%Y/%m/%e')}}
                    </div>

                    <div class="theaddiv">
                        <div class="theaddiv">

                            تائید معاون:{{$receiptdetails->is_moaven? 'بله' : 'خیر'}}
                            <p></p> تائید ذیحساب:{{$receiptdetails->is_zihesab? 'بله' : 'خیر'}}
                        </div>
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
        @foreach($resids as $resid)
            <tr wire:key="{{$resid->id}}">
                <td>{{$loop->iteration}}</td>
                <td>{{$resid->kala_id}}</td>
                <td>{{$resid->kala->name}}</td>
                <td>{{$resid->kala->kalatype->type}}</td>
                @if(!$isconfirmed)
                    <td>
                        {{$resid->description}}</td>
                    <td>{{$resid->numbers}}</td>
                    <td>
                        {{number_format($resid->price, 0, '.', ',')}}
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

            <td colspan="4">
                <div style="padding: 5px">
                    {{ $resids->links('cpag.custom5') }}

                    {{--                    <div class="links"><a href="#">&laquo;</a> <a class="active"  href="#">1</a> <a href="#">2</a> <a href="#">3</a> <a href="#">4</a> <a href="#">&raquo;</a></div>--}}
                </div>
            </td>
            <td colspan="3  " style="padding: 0; color: black;font-size: 0.8rem">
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
                class="nextbutton" wire:click="updateresid"
                wire:confirm="آیا از ذخیره تغییرات مطمعنید"
            >تائید و امضاء
            </button>

        @endif
        <a href="/moaven/receipts" wire:navigate>
            <button class="nextbutton">رسید ها</button>
        </a>
            <a href="/moaven/ReceiptPrint/{{$receiptdetails->id}}" target="_blank">
                <button
                    class="nextbutton"
                    {{--            wire:click="print"--}}
                >پرینت
                </button>
            </a>
    </div>
    {{--    <div class="buttongroupdiv">--}}
    {{--    @if($receiptdetails->is_moaven)--}}
    {{--            <div style="display: flex;flex-direction: column;width: 300px">--}}
    {{--        امضای معاون--}}
    {{--        @dd($receiptdetails->moaven_id.'.png');--}}

    {{--        <img src="{{asset(route('signature.show', ['filename' => $receiptdetails->moaven_id.'.png'])) }}"--}}
    {{--             width="200px"--}}
    {{--             height="150px"--}}
    {{--             alt="Signature">--}}

    {{--        </div>--}}

    {{--    @endif--}}
    {{--        @if($receiptdetails->is_zihesab)--}}
    {{--            <div style="display: flex;flex-direction: column;width: 300px">--}}
    {{--                امضای ذیحساب--}}

    {{--                --}}{{--        @dd($receiptdetails->moaven_id.'.png');--}}

    {{--                <img src="{{asset(route('signature.show', ['filename' => $receiptdetails->zihesab_id.'.png'])) }}"--}}
    {{--                     width="200px"--}}
    {{--                     height="150px"--}}
    {{--                     alt="Signature">--}}

    {{--            </div>--}}

    {{--        @endif--}}
    {{--    </div>--}}
    {{--</div>--}}


    <x-livewire-alert::scripts/>

