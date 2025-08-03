<div id="content" class="content" >


    @if($this->isdraft()==0)
        <div style="margin: 200px">

            <h1 style="color: red">
                پیشنویس کالایی وجود ندارد
            </h1>

        </div>

    @else
        <h1 style="font-size: 1.5rem">پیش نویس رسید</h1>
        <table class="blueTable">
            <thead>
            <tr>
                <th style="">ردیف</th>
                <th>شماره کالا</th>
                <th>نام کالا</th>
                <th>نوع کالا</th>
                <th>توضیحات</th>
                <th>تعداد</th>
                <th>قیمت واحد(ریال)</th>
                <th>حذف</th>
                <th>قیمت کل</th>
            </tr>
            </thead>

            <tbody>

            {{--        {{dd($drafts)}}--}}
            @foreach($drafts as $key=>$draft)
                <tr>
                    <td>{{$loop->iteration}}</td>
                    <td>{{$draft->kala_id}}</td>
                    <td>{{$draft->kala->name}}</td>
                    <td>{{$draft->kala->kalatype->type}}</td>
                    <td> <textarea step="0.001"
                                   wire:model.live="description.{{$draft->id}}"
                                   style="resize: none;"
                                   class="text"></textarea>
                    </td>
                    <td>
                        <input type="number"
                               step="0.001"
                               required
                               wire:model.live="requestnumber.{{$draft->id}}"
                               class="text"
                        >
                        @error('requestnumber.'.$draft->id) <span style="color: red">{{ $message }}</span> @enderror
                    </td>

                    <td>
                        <input type="text" step="0.001" required
                               wire:model.live="price.{{$draft->id}}"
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


                        @error('price.'.$draft->id) <span style="color: red">{{ $message }}</span> @enderror
                    </td>
                    <td>
                        <button class="deletebutton" style="margin: 10px"
                                wire:click="deleting({{$draft->id}})">
                            <i class="fa">&#xf00d;</i></button>
                    </td>
                    <td>

                    @if(empty($requestnumber[$draft->id]))
                        {{$sum[$draft->id]=0}}
                        @else
                        {{$sum[$draft->id]=number_format($requestnumber[$draft->id]*intval(str_replace(',', '',$price[$draft->id])))}}</td>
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
                <td colspan="3" style="color: black">تحویل دهنده:
                    <input type="text"
                           required
                           wire:model.live="delivery"
                    >
                    @error('delivery') <span style="color: red">{{ $message }}</span> @enderror
                </td>
                <td colspan="4">
                    {{ $drafts->links('cpag.custom3') }}
                    {{--                    <div class="links"><a href="#">&laquo;</a> <a class="active"  href="#">1</a> <a href="#">2</a> <a href="#">3</a> <a href="#">4</a> <a href="#">&raquo;</a></div>--}}
                </td>
                <td colspan="3" style="padding: 0;  color: black;font-size: 0.7rem">

                    {{  NumberToWords::transformNumber('fa', $totalSum)}} ريال


                </td>
                <td colspan="1" style="color: black;font-size: 1.1rem">
                    جمع: {{ $formattedTotalSum }}
                </td>

            </tr>
            </tfoot>


            </tbody>

        </table>

        <div style="

    display: flex;
    width: 100%;
    flex-direction: row;
    justify-content: space-between;
    margin-top: 1.5rem;

">

            <a href="/residkalasearch" wire:navigate>
                <button class="nextbutton"> کالاها</button>
            </a>

            <button
                @if($this->isdraft()==0)
                    disabled
                @endif
                class="nextbutton" wire:click="save"
                wire:confirm="آیا از ثبت رسید مطمعنید؟"
            >تائید لیست رسید
            </button>
        </div>
    @endif
    <script src="/assets/js/sweetalert2@11.js"></script>
    <x-livewire-alert::scripts/>
</div>

