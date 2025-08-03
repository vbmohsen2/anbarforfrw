
<form   wire:submit.prevent="passwordchange" style="position: fixed;top: 200px;left:35%; display: flex;flex-direction: column;justify-content: space-between;
        border-color: black;padding: 20px; box-shadow: 0 4px 8px 0 rgba(0,0,0,0.2);
        background-color: #93a098; width:30%;height: 300px">
    @csrf
    <div style="text-align: center">
        تغییر رمز
        با نام کاربری:
        {{$user->name}}
        و شماره کاربری:
        {{$user->id}}
    </div>

    <div>
        <label for="oldpassword">رمز فعلی</label>
        <input id="oldpassword" wire:model.live="oldpassword" autocomplete="off" type="password"/>
        @error('oldpassword') <span style="color: red">{{ $message }}</span> @enderror
    </div>

    <div>
        <label for="password">رمز جدید</label>
        <input id="password" wire:model.live="password" minlength="6" autocomplete="off" type="password"/>
        @error('password') <span style="color: red">{{ $message }}</span> @enderror
    </div>
    <div>
        <label for="kalatype">تکرار رمز</label>
        <input id="password_confirmation" wire:model.live="password_confirmation" autocomplete="off" type="password"/>
        @error('password_confirmation') <span style="color: red">{{ $message }}</span> @enderror
    </div>
    <div style="text-align: center">
        <button type="submit">تغییر رمز</button>
        <button wire:click="">انصراف</button>
    </div>
</form>

<x-livewire-alert::scripts/>
