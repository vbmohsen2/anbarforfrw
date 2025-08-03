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
            <th>تعداد موجود</th>
            <th>قیمت هر واحد</th>


        </tr>
        </thead>
        <tfoot>
        <tr>
            <td colspan="4">
                <div style="padding: 5px">
                    {{ $kalas->links('cpag.custom3') }}
                </div>
            </td>
            <td>
                <div style="color: black">صفحه بندی</div>
                <select name="asker" wire:model.change="paginate"  id="" >
                    <option value="10">10</option>
                    <option value="50">50</option>
                    <option value="100">100</option>
                    <option value="1000">1000</option>
                </select>
            </td>
        </tr>
        </tfoot>
        <tbody>
        @foreach($kalas as $key=>$kala)
            <tr wire:key="{{$kala->id}}">
                <td>{{$kala->id}}</td>
                <td>{{$kala->name}}</td>
                <td>{{$kala->kalatype->type}}</td>

                <td>{{$kala->inventory}}</td>
                <td>
                    {{number_format($kala->price)}}
                </td>


            </tr>

        @endforeach


        </tbody>

    </table>


    <x-livewire-alert::scripts/>
</div>

