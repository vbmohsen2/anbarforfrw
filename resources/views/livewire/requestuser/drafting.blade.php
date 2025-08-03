<div id="content" class="content">


    @if($this->isdraft()==0)
        <div style="margin: 200px">

        <h1 style="color: red">
           پیشنویس  کالایی وجود ندارد
        </h1>

        </div>

    @else
        <h1 style="font-size: 1.5rem">پیش نویس لیست کالاهای درخواستی</h1>
    <table class="blueTable">
        <thead>
        <tr>
            <th style="">ردیف</th>
            <th>شماره کالا</th>
            <th>نام کالا </th>
            <th>نوع کالا </th>
            <th>تعداد درخواستی</th>
        </tr>
        </thead>
        <tfoot>
        <tr>
            <td colspan="6">
                {{ $drafts->links('cpag.custom') }}
                {{--                    <div class="links"><a href="#">&laquo;</a> <a class="active"  href="#">1</a> <a href="#">2</a> <a href="#">3</a> <a href="#">4</a> <a href="#">&raquo;</a></div>--}}
            </td>
        </tr>
        </tfoot>
        <tbody>

        {{--        {{dd($drafts)}}--}}
        @foreach($drafts as $key=>$draft)
            <tr>
                <td>{{$loop->iteration}}</td>
                <td>{{$draft->kala_id}}</td>
                <td>{{$draft->kala->name}}</td>
                <td>{{$draft->kala->kalatype->type}}</td>


                <td>

                    <input type="number" step="0.001" required
                        wire:model.live="requestnumber.{{$draft->id}}"
                            class="text">
                    @error('requestnumber.'.$draft->id) <span style="color: red">{{ $message }}</span> @enderror
                    <button class="deletebutton" style="margin: 10px"
                            wire:click="deleting({{$draft->id}})">
                        <i class="fa">&#xf00d;</i></button>
                </td>


            </tr>

        @endforeach
        {{--            @foreach($kalaa as $item){{$item}} @endforeach--}}
        {{--            @if($kalaa){{$kalaa[0]}} @endif--}}

        </tbody>

    </table>
    <div style="

    display: flex;
    width: 100%;
    flex-direction: row;
    justify-content: space-between;
    margin-top: 1.5rem;


">

            <a href="/kalasearch" wire:navigate><button class="nextbutton"> کالاها</button></a>

        <button
            @if($this->isdraft()==0)
                disabled
            @endif
            class="nextbutton" wire:click="save"
                wire:confirm="آیا از ثبت درخواست مطمعنید؟"
        >تائید لیست درخواست</button>
    </div>
    @endif
    <script src="/assets/js/sweetalert2@11.js"></script>
    <x-livewire-alert::scripts/>
</div>

