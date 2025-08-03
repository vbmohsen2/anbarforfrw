<div id="content" class="content">
    <h1 style="font-size: 1.5rem">کالا ها</h1>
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
                <td>
                    <input type="text" step="0.001" required
                           wire:model.live="price.{{$kala->id}}"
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
    <div class="buttongroupdiv">

        @if($showaddkalaform)

            <div  style="position: fixed;top: 200px;;display: flex;flex-direction: column;justify-content: space-between;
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

        <a href="/receiptdrafting" wire:navigate>
            <button class="nextbutton" @if(($this->isdraft()==0))
                        disabled
                    @endif>
                    پیش نویس</button>
        </a>

            @if($kalas->count()==0)
                <button wire:click="$toggle('showaddkalaform')"
                    class="nextbutton"> اضافه کردن کالا </button>
            @endif



    </div>


    <x-livewire-alert::scripts/>
</div>

