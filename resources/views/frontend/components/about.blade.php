<!-- =====About House Start===== -->
<section class="about-house section_gap">
    <div class="container">

        @if ($data['component'] == 'home')
            <div class="row">
                <div class="col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="about-house-img">
                        <img src="{{ asset('storage/' . $data['aboutPage']->image) }}" alt="contact-img">
                    </div>
                </div>
                <div class="col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="about-house-explain">
                        <h3>{{ $data['aboutPage']->title }}</h3>

                        <p>{!! Str::limit($data['aboutPage']->description, 1000) !!}</p>

                        <a href="{{ route('about_us') }}" class="read__more">Read More...</a>
                    </div>
                </div>
            </div>
        @else
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="about-house-img about-page">
                        <img src="{{ asset('storage/' . $data['aboutPage']->image) }}" alt="contact-img">
                    </div>
                </div>
                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="about-house-explain">
                        <h3>{{ $data['aboutPage']->title }}</h3>
                        <p>{!! $data['aboutPage']->description !!}</p>
                    </div>
                </div>
            </div>
        @endif


    </div>
</section>
<!-- =====About House End===== -->
