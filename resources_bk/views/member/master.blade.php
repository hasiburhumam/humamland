@php
    use App\Services\GeneralService;
    $setting = (new GeneralService())->generalSetting();
@endphp
<!DOCTYPE html>
<html>
<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{ asset('storage/'.$setting->fav_icon) }}"/>
    <title></title>
    @include('include.backend_css')
    <style>
        input[type="number"]::-webkit-outer-spin-button,
        input[type="number"]::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        input[type="number"] {
            -moz-appearance: textfield;
        }
    </style>
</head>
<body>
    <div id="member">
        <router-view></router-view>
    </div>
    <script src="{{ asset('js/member.js') }}" type="text/javascript"></script>
    <script src="{{asset('js/html2canvas.min.js')}}"></script>
</body>
</html>
