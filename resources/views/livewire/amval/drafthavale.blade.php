<div id="content" class="content" >


    @if($this->isdraft()==0)
        <div style="margin: 200px">

            <h1 style="color: red">
                پیشنویس حواله وجود ندارد
            </h1>

        </div>

    @else
        <h1 style="font-size: 1.5rem">پیش نویس حواله</h1>

        <table class="blueTable">
            <thead>
            <tr>
                <th style="">ردیف</th>
                <th>شماره کالا</th>
                <th>نام کالا</th>
                <th>نوع کالا</th>
                <th>توضیحات</th>
                <th>تعداد</th>
                <th>تعداد موجود</th>
                <th>قیمت واحد(ریال)</th>
                <th>قیمت کل</th>
                <th>حذف</th>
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
                    <td> <textarea maxlength="100"
                                   wire:model.live="description.{{$draft->id}}"
                                   style="resize: none;width: fit-content"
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
                    <th>{{$draft->kala->inventory}}</th>

                    <td>
                     {{number_format($price[$draft->id])}}
                    </td>

                    <td>

                        @if(empty($requestnumber[$draft->id]))
                            {{$sum[$draft->id]=0}}
                        @else
                            {{$sum[$draft->id]=number_format($requestnumber[$draft->id]*intval(str_replace(',', '',$price[$draft->id])))}}
                    </td>
                    @endif
                    <td>
                        <button class="deletebutton" style="margin: 10px"
                                wire:click="deleting({{$draft->id}})">
                            <i class="fa">&#xf00d;</i></button>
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
                <td colspan="3" style="color: black">تحویل گیرنده:
                    <input type="text"
                           required
                           wire:model.live="delivery"
                    >
                    @error('delivery') <span style="color: red">{{ $message }}</span> @enderror
                    <div style="padding-top: 5px">
                        <label for="asker" style="margin: 0 5px">واحد درخواست کننده:</label>
                        <select name="asker" wire:model.change="asker"  id="" >
                            <option value=""></option>
                            @foreach($user as $us)
                                <option value="{{$us->id}}">{{$us->position}}</option>
                            @endforeach
                        </select>

                        @error('asker') <span style="color: red">{{ $message }}</span> @enderror
                    </div>
                    @if($drafts[0]->request_id)
                    <div style="padding-top: 5px">
                        شماره درخواست:{{$drafts[0]->request_id}}
                    </div>
                    @endif
                </td>
                <td colspan="4">
                    {{ $drafts->links('cpag.custom3') }}
                    {{--                    <div class="links"><a href="#">&laquo;</a> <a class="active"  href="#">1</a> <a href="#">2</a> <a href="#">3</a> <a href="#">4</a> <a href="#">&raquo;</a></div>--}}
                </td>
                <td colspan="2" style="padding: 0;  color: black;font-size: 0.7rem">

                    {{  NumberToWords::transformNumber('fa', $totalSum)}} ريال


                </td>
                <td colspan="1" style="color: black;font-size: 1.1rem">
                    جمع: {{ $formattedTotalSum }}
                </td>

            </tr>
            </tfoot>


            </tbody>

        </table>
        @if($drafts[0]->request_id)
        <p style="color: red">این پیش نویس حواله از یک درخواست کالا ایجاد شده است .ویرایش این حواله با مسئولیت همراه است </p>
        @endif
        <div style="

    display: flex;
    width: 100%;
    flex-direction: row;
    justify-content: space-between;
    margin-top: 1.5rem;

">

            <a href="/amval/createhavale" wire:navigate>
                <button class="nextbutton"> کالاها</button>
            </a>

            <button
                @if($this->isdraft()==0)
                    disabled
                @endif
                class="nextbutton" wire:click="save"
                wire:confirm="آیا از ثبت حواله مطمعنید؟"
            >ثبت حواله
            </button>
        </div>
    @endif
    <script src="/assets/js/sweetalert2@11.js"></script>
    <x-livewire-alert::scripts/>
</div>

