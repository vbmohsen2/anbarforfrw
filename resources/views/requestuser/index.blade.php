@extends('layouts.master')
@section('main')
    <div id="content" class="content">
        <h2 style="padding-bottom:1rem">لیست درخواست کالا ها از انبار</h2>
        <table class="blueTable">
            <thead>
            <tr>
                <th>شماره</th>
                <th>شماره کالا</th>
                <th>نام کالا</th>
                <th>تعداد درخواستی</th>
                <th>تعداد مورد موافقت</th>
                <th>حذف/ویرایش</th>
            </tr>
            </thead>
            <tfoot>
            <tr>
                <td colspan="6" >

                    {{ $requestuser->links('cpag.custom') }}
{{--                    <div class="links"><a href="#">&laquo;</a> <a class="active"  href="#">1</a> <a href="#">2</a> <a href="#">3</a> <a href="#">4</a> <a href="#">&raquo;</a></div>--}}
                </td>
            </tr>
            </tfoot>
            <tbody>
            @foreach($requestuser as $req)
            <tr>
{{--                todo :should add user like =>$req->kala->user->kala_id--}}
                <td>{{$req->id}}</td>
                <td>{{$req->kala_id}}</td>
                <td>{{$req->kala_name}}</td>
                <td>{{$req->request_number}}</td>
                <td>{{$req->accepted_number}}</td>
                <td><div class="links"><a href="#">حذف</a> - <a href="#">ویرایش</a> </div>  </td>
            </tr>
            @endforeach
            </tbody>
        </table>

    </div>
@endsection
