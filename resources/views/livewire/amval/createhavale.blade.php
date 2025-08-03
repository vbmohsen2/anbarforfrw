<div id="content" class="content">
    <h1 style="font-size: 1.5rem">ایجاد حواله</h1>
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
            <th>حذف</th>
        </tr>
        </thead>
        <tfoot>
        <tr>
            <td colspan="6">
                <div style="padding: 5px">
                    {{ $kalas->links('cpag.custom3') }}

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
                                wire:click="addtodraft({{$kala->id}},{{$requestnumber[$kala->id]?? ""}})">
                            <i class="fa fa-cart-plus"></i></button>

                    </div>

                </td>
                <td>
                    <button class="deletebutton" style="margin: 10px"
                            wire:click="deleting({{$kala->id}})">

                        <i class="fa">&#xf00d;</i></button>
                </td>

            </tr>

        @endforeach


        </tbody>

    </table>
    <div style="
    display: flex;
    width: 100%;
    justify-content: end;
    margin-top: 1.5rem;

">
        <form
            action="/amval/drafthavale"
        >
            <button @if(($this->isdraft()==0))
                        disabled
                    @endif
                    class="nextbutton">پیش نویس</button>
        </form>
    </div>

    <x-livewire-alert::scripts/>
</div>

