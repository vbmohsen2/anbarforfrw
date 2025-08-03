
<div id="content" class="content">
    <h1 style="font-size: 1.5rem">لیست درخواست ها</h1>
    <table class="blueTable">
        <thead>
        <tr>
            <th style="">شماره درخواست</th>
            <th>تعدادی از کالاهای درخواستی</th>
            <th>تائید معاون</th>
            <th>تائید دیحساب</th>

        </tr>
        </thead>
        <tfoot>
        <tr>
            <td colspan="6">
                <div style="padding: 5px">
                    {{--                    @dd($requests)--}}
                    {{ $requests->links('cpag.custom3') }}
                    {{--                    todo make custom2 pretteier--}}

                    {{--                    <div class="links"><a href="#">&laq uo;</a> <a class="active"  href="#">1</a> <a href="#">2</a> <a href="#">3</a> <a href="#">4</a> <a href="#">&raquo;</a></div>--}}
                </div>
            </td>
        </tr>
        </tfoot>
        <tbody>
        @foreach($requests as $key=>$request)

            <tr @if(\App\Models\Order::where('request_id',$request->id)->count()==0) style="font-weight: bolder"@endif>
                <td>{{$request->id}}</td>
                <td>
                    @foreach($requestkalas->where('request_id',$request->id)->take(3)->get() as $req)
                        @if($loop->index<5)
                            {{$req->kala->name}},
                        @endif
                    @endforeach
                    ...
                </td>
                <td>{{$request->is_moaven? 'بله' : 'خیر'}}</td>
                {{--                to do : lets beutiful it--}}
                <td>{{$request->is_zihesab? 'بله' : 'خیر'}}</td>
                <td><a href="/amval/request/{{$request->id}}" wire:navigate>جزئیات</a></td>
            </tr>

        @endforeach
        </tbody>

    </table>


    <x-livewire-alert::scripts/>
</div>
<script type="text/javascript">
    $(document).ready(function () {
        $('.start-date').persianDatepicker({
            observer: true,
            initialValueType: 'persian',
            format: 'YYYY/MM/DD',
            initialValue: false,
            autoClose: true,
            onSelect: function(unix){
            @this.set('searchstartdate', new persianDate(unix).format('YYYY/MM/DD'), true);
            }
        });
    });
    $(document).ready(function () {
        $('.end-date').persianDatepicker({
            observer: true,
            initialValueType: 'persian',
            format: 'YYYY/MM/DD',
            initialValue: false,
            autoClose: true,
            onSelect: function(unix){
            @this.set('searchenddate', new persianDate(unix).format('YYYY/MM/DD'), true);
            }
        });
    });

</script>

