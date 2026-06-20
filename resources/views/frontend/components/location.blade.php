<!-- =====call email and location start====== -->
<section class="call_email_and_location_area">
    <div class="container">
        <div class="row gx-4 gy-4">
            <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="side_title">
                    <h3>Contact Us <div class="underline"><span></span></div></h3>
                </div>
            </div>
            <div class="col-lg-4 col-md-12 col-sm-12 col-12">
                <div class="call">
                    <div class="call_icon"><i class="fa fa-phone"></i></div>
                    <p><span>Call : </span> {{ $setting->contact_number }}</p>
                    <p><span>Office Time : </span>{{ $setting->office_time }}</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-12 col-sm-12 col-12">
                <div class="email">
                    <div class="email_icon"><i class="fa fa-envelope-o" aria-hidden="true"></i></div>
                    <p><span>Email : </span>{{ $setting->contact_email }} </p>
                    <p><span>Web : </span> {{ $setting->website_link }} </p>
                </div>
            </div>
            <div class="col-lg-4 col-md-12 col-sm-12 col-12">
                <div class="location">
                    <div class="location_icon"><i class="fa fa-map-marker" aria-hidden="true"></i> </div>
                    <p> <span>Address : </span> {{ $setting->contact_address }}</p>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- =====call email and location end====== -->