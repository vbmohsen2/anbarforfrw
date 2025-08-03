<div id="content" class="content">
    <h1 style="font-size: 1.5rem">
        <p>
            اداره کل منابع طبیعی و آبخیزداری استان اردبیل
        </p>
        <p>

        </p>
    </h1>
    <table class="blueTable">
        <thead>
        <tr style="background-color: #cacaca;color: black; ">
            <th colspan="9">
                <div style="padding-right: 20px;padding-left: 20px" >
                    <p>رسید انبار</p>
                    <div class="theaddiv">
                        <div class="theaddiv">تحویل دهنده: {{$receiptdetails->delivery}}</div>
                        شماره رسید: {{$receiptdetails->id}}
                    </div>
                    <div class="theaddiv">
                        <div class="theaddiv">
                            تحویل گیرنده :{{$receiptdetails->user->name}}</div>
                        تاریخ رسید: {{jdate($receiptdetails->created_at)->format('%Y/%m/%e')}}
                    </div>

                </div>
            </th>
        </tr>
        <tr>
            <th style="">ردیف</th>
            <th style="">شماره کالا</th>
            <th> نام کالا</th>
            <th>نوع کالا</th>
            <th> توضیحات</th>
            <th>تعداد</th>
            <th>قیمت (ریال)</th>
            <th>قیمت کل(ريال)</th>

        </tr>
        </thead>

        <tbody>
        @foreach($resids as $resid)
            <tr wire:key="{{$resid->id}}">
                <td>{{$loop->iteration}}</td>
                <td>{{$resid->kala_id}}</td>
                <td>{{$resid->kala->name}}</td>
                <td>{{$resid->kala->kalatype->type}}</td>

                    <td>
                        {{$resid->description}}
                    </td>
                    <td>
                        {{$resid->numbers}}
                    </td>
                    <td>
                        {{number_format($resid->price, 0, '.', ',')}}
                    </td>

                <td>
                    {{$sum[$resid->id]=number_format($numbers[$resid->id]*intval(str_replace(',', '',$price[$resid->id])))}}

                </td>

        @endforeach

        @php
            $sumWithoutSeparators = array_map(function ($value) {
                return intval(str_replace(',', '', $value));
            }, $sum);

            $totalSum = array_sum($sumWithoutSeparators);

            // Format the total sum with thousands separator
            $formattedTotalSum = number_format($totalSum);
        @endphp



        <tr>

            <td colspan="3">

            </td>

            <td colspan="4" style="padding: 0; color: black;font-size: 0.8rem">
                @php
                    use NumberToWords\NumberToWords;
                @endphp
                {{  NumberToWords::transformNumber('fa', $totalSum)}} ريال


            </td>
            <td colspan="1" style="color: black;font-size: 1.1rem">
                جمع: {{ $formattedTotalSum }}
            </td>

        </tr>



        </tbody>

    </table>

    <div class="buttongroupdiv">
        <div style="display: flex;flex-direction: column;width: 300px">
            امضای انباردار
            {{--        @dd($receiptdetails->moaven_id.'.png');--}}

            <img src="{{asset(route('signature.show', ['filename' => $receiptdetails->user_id.'.png'])) }}"
                 width="200px"
                 height="150px"
                 alt="Signature">

        </div>
        @if($receiptdetails->is_moaven)
            <div style="display: flex;flex-direction: column;width: 300px">
                امضای معاون
                {{--        @dd($receiptdetails->moaven_id.'.png');--}}

                <img src="{{asset(route('signature.show', ['filename' => $receiptdetails->moaven_id.'.png'])) }}"
                     width="200px"
                     height="150px"
                     alt="Signature">

            </div>

        @endif
        @if($receiptdetails->is_zihesab)
            <div style="display: flex;flex-direction: column;width: 300px">
                امضای ذیحساب



                <img src="{{asset(route('signature.show', ['filename' => $receiptdetails->zihesab_id.'.png'])) }}"
                     width="200px"
                     height="150px"
                     alt="Signature">

            </div>

        @endif
    </div>
{{--    <script>--}}
{{--        // Add a JavaScript function to automatically trigger print after page load--}}
{{--        document.addEventListener('DOMContentLoaded', function() {--}}
{{--            // Trigger the print functionality--}}
{{--            window.print();--}}
{{--        });--}}
{{--    </script>--}}
</div>
<x-livewire-alert::scripts/>
<script type="text/javascript">
    window.print();

</script>

