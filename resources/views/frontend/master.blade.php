@php
    use App\Services\GeneralService;
    $setting = (new GeneralService())->generalSetting();
@endphp
@include('frontend.layouts.header')
@yield('content')
@include('frontend.components.location')
@include('frontend.components.map')
@include('frontend.layouts.footer')
