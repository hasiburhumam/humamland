@php
    use App\Services\GeneralService;
    $setting = (new GeneralService())->generalSetting();
@endphp
@extends('frontend.master')
@section('content')
  
    <!-- =====Slider Section Start===== -->
    <!-- <section class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                @foreach ($data['banners'] as $item)
    <div class="carousel-item active top_banner_image">
                        <img src="{{ asset('storage/' . $item->image) }}" class="d-block w-100" alt="banner1">
                    </div>
    @endforeach
            </div>
        </section> -->



    <!-- =====Slider Section Start===== -->
    <section class="owl-carousel banner_slider_active">
        @foreach ($data['banners'] as $item)
            <div class="carousel-item active top_banner_image">
                <img src="{{ asset('storage/' . $item->image) }}" class="d-block w-100" alt="banner1">
            </div>
        @endforeach
    </section>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
    <!-- =====Slider Section End===== -->

    @include('frontend.components.about')
    @include('frontend.components.project_statistics')
    @include('frontend.components.projects')
    @include('frontend.components.director')
    @include('frontend.components.all-gallery')
    @include('frontend.components.review')
    @include('frontend.components.managing-commitee')
    @include('frontend.components.certificate')
@endsection
