<div id="content" style="flex-direction: column" class="content">
    <style>
        .inputbox {
            border-radius: 5px;
            width: 99%;
            height: 3vh;
            font-size: 1rem;

        }
        .inputbox:focus {
            outline: none;
        }


    </style>
    <h2 style="text-align: center;padding-bottom: 20px">کاربر {{$user->id}}</h2>
    <form wire:submit.prevent="save" >
        {{--<div style="justify-content: center">--}}

        {{--</div>--}}
        @csrf
        <div style="display: flex;flex-direction: row;background-color: rgba(152,147,144,0.33);padding: 50px">


            <div>
                <div style="padding: 15px;">نام کاربری
                    <input type="text" wire:model="username"  autocomplete="off"  class="inputbox">
                    @error('username') <span style="color: red"> {{ $message }}</span> @enderror
                </div>
                <div style="padding: 15px;">نام و نام خانوادگی
                    <input type="text" wire:model="name"  autocomplete="off"  class="inputbox">
                    @error('name') <span style="color: red">{{ $message }}</span> @enderror
                </div>
{{--                <div style="padding: 15px;">پسورد--}}
{{--                    <input type="password"  wire:model="password" autocomplete="off"   class="inputbox">--}}
{{--                    @error('password') <span style="color: red">{{ $message }}</span> @enderror--}}
{{--                </div>--}}
{{--                <div style="padding: 15px;">تکرار پسورد--}}
{{--                    <input type="password" id="password_confirmation" name="password_confirmation"  wire:model="password_confirmation" autocomplete="off"   class="inputbox">--}}
{{--                    @error('password_confirmation') <span style="color: red">{{ $message }}</span> @enderror--}}
{{--                </div>--}}
                <div style="padding: 15px;">ایمیل
                    <input type="email" name="email" wire:model="email"   autocomplete="off"  class="inputbox">
                    @error('email') <span style="color: red">{{ $message }}</span> @enderror
                </div>
                <div style="padding: 15px;">
                    @if($usertype!=6)
                        فایل امضا

                        <input type="file"   wire:model.live="signature"  >

                        @error('signature') <span style="color: red" class="error">{{ $message }}</span>

                    @enderror

                        <div style="margin: 20px">
                            @if($user->id!=6)
                                <img src="{{asset(route('signature.show', ['filename' => $user->id.'.png'])) }}"
                                     width="200px"
                                     height="150px"
                                     alt="Signature">
                            @endif
                        </div>
                    @endif
                </div>
            </div>
            <div>
                <div style="padding: 15px;">عنوان
                    <input type="text" name="username" wire:model="position"   autocomplete="off"  class="inputbox">
                    @error('position') <span style="color: red">{{ $message }}</span> @enderror
                </div>
                <div style="padding: 15px;">نوع کاربر
                    <select class="inputbox" id="kalatype" wire:model.change="usertype">
                        @foreach(\App\Models\Usertype::orderby('type','desc')->get() as $type)
                            <option  value="{{$type->id}}">{{$type->type}}</option>
                        @endforeach
                    </select>
                </div>
                <div style="padding: 15px;">
                <input type="checkbox"  wire:model.live="is_active" @if($is_active) checked @endif value="{{$is_active}}" >
                <label for="">فعال</label>
                </div>
            {{$is_active}}
            </div>

        </div>
        <div  style="
     display: flex;
     width: 100%;
     flex-direction: row;
     justify-content: space-between;
     margin-top: 1.5rem;" ><button  type="submit" class="nextbutton">ذخیره</button>
            <button  type="button"  class="nextbutton"><a href="/changepassword/{{$user->id}}"> تغییر رمز </a></button>
            <button  type="button" class="nextbutton"><a href="/usersshow"> لیست کاربران </a></button>
        </div>
    </form>
</div>

<x-livewire-alert::scripts/>
