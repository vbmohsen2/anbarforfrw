<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>ورود به برنامه انبارداری </title>
</head>
<body>

<div class="main">
    <form method="POST" action="/login">
        @csrf
        <div class="logindiv">
            <div class="logodiv">
                <img src="img/frw_logo.png" width="150px" height="150px">
            </div>
            <div class="loginp">
                سامانه انبارداری
                <p>اداره منابع طبیعی استان اردبیل</p>
            </div>

            <div class="inputgroup">
                <input type="text" name="username" required placeholder="نام کاربری" value="{{ old('username') }}" class="inputbox">

            </div>
            <div class="inputgroup">
                <input type="password" name="password"  required placeholder="رمز ورود" value="{{ old('password') }}" class="inputbox">
{{--                @error('password')--}}
{{--                <p class="text-red-500 text-xs mt-1">--}}
{{--                    {{$message}}--}}
{{--                </p>--}}
{{--                @enderror--}}
            </div>
            @error('username')
            <p class="errormessage">
                {{$message}}
            </p>
            @enderror
            <div class="submitdiv">
                <input type="submit" value="ورود" class="submitbutton"/>
            </div>

        </div>

    </form>
</div>
</body>
</html>


<style>
    @font-face {
        font-family: BYekan;
        font-style: normal;
        font-weight: 100;
        src: url("/assets/fonts/BYekan/BYekan-webfont.eot");
        src: url("/assets/fonts/BYekan/BYekan-webfont.woff") format("woff"),
        url("/assets/fonts/BYekan/BYekan-webfont.ttf") format("ttf");
    }

    * {
        font-family: BYekan, sans-serif;;
    }

    .main {
        height: 90vh;
        display: flex;
        align-items: center;
        justify-content: center;

    }

    .logindiv {

        background-color: #93a098;
        /*border: 2px solid black;*/
        width: 25vw;
        height: auto;
        padding-top: 50px;
        display: flex;
        box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2),
        0 6px 20px 0 rgba(0, 0, 0, 0.19);
        /*padding-top: 15px;*/
        flex-direction: column;
        align-items: center;
        border-radius: 10px;
    }

    .logodiv {
        margin-top: 50px;

    }

    .loginp {
        text-align: center;
        margin-top: 20px;
        font-size: 1.2rem;
    }

    .inputgroup {

        margin-top: 20px;
        width: 90%;
        background-color: white;
        border-radius: 10px;
        padding: 5px;
    }

    .inputbox {
        border: none;
        width: 99%;
        height: 3vh;
        font-size: 1rem;
    }

    .inputbox:focus {
        outline: none;
    }

    .submitdiv {
        margin-top: 50px;
        margin-bottom: 50px;
    }

    .submitbutton {
        font-size: 1.5rem;
        width: 200px;
        border-radius: 10px;
        cursor: pointer;
    }
    .errormessage{
        color: red;
        font-size: 0.7rem;
    }

</style>
