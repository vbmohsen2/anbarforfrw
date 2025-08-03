<div id="content" class="content">
    <h1 style="font-size: 1.5rem">کاربران</h1>
    <table class="blueTable">
        <thead>
        <tr>
            <th style="">شناسه کاربر</th>

            <th>نام و نام خانوادگی
                <input type="text" autocomplete="off" placeholder="جستجو در نام و نام خانوادگی" wire:model.live="searchinname"
                       name="search">
            </th>
            <th>نام کاربری
                &nbsp;&nbsp;
                <input type="text" autocomplete="off" placeholder="جستجو در نام کاربری" wire:model.live="searchinusername"
                       name="search">
            </th>
            <th>عنوان
                <input type="text" autocomplete="off" placeholder="جستجو در عنوان" wire:model.live="searchinname"
                       name="search">
            </th>
            <th>نوع کاربر</th>
            <th>فعال</th>


        </tr>
        </thead>
        <tfoot>
        <tr>
            <td colspan="6">
                <div style="padding: 5px">
                    {{ $users->links('cpag.custom3') }}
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

        @foreach($users as $key=>$user)
            <tr wire:key="{{$user->id}}">
                <td>{{$user->id}}</td>
                <td>{{$user->name}}</td>
                <td>{{$user->username}}</td>
                <td>{{$user->position}}</td>
                <td>{{$user->usertype->type}}</td>
                <td>{{$user->is_active? 'بله' : 'خیر'}}</td>
                <td><a href="/userdetails/{{$user->id}}">جزئیات</a></td>

            </tr>

        @endforeach


        </tbody>

    </table>



</div>
<x-livewire-alert::scripts/>
