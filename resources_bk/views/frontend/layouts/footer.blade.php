<!-- ===== Footer Start===== -->
<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                <div class="about_us">
                    <h4>About Us</h4>
                    <p>
                        {{ $setting->about_us }}
                    </p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                <div class="contact_us_part">
                    <div class="contact_us">
                        <h4>Contact Us</h4>

                        <div class="communicate">
                            <p><span class="boldfont">Phone : </span><a href="tel:{{ $setting->contact_number }}"
                                    class="normalfont"> {{ $setting->contact_number }}</a>
                            </p>
                            <p><span class="boldfont">Email : </span><a href="mail:{{ $setting->contact_email }}"
                                    class="normalfont"> {{ $setting->contact_email }}</a>
                            </p>
                            <p><span class="boldfont">Working Hours : </span><span class="normalfont">
                                    {{ $setting->office_time }}</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                <div class="image_gallery">
                    <h4>Facebook Page</h4>
                    <iframe
                        src="{{ $setting->facebook_url }}">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
    </div>

</footer>
<!-- ===== Footer End===== -->


<!-- Whatsapp start -->
<div id="whatsapp_id" class="fixed_footer_whatsapp_icon" onclick="whatsapp()">
        <span class="whatsapp_close">
        <i class="fa fa-times" aria-hidden="true"></i>
        </span>
        <a class="whatsapp_icon" href="https://wa.me/+88{{ $setting->contact_number }}" target="_blank">
            <i class="fa fa-whatsapp"></i>
        </a>
</div>
    <!-- Whatsapp end -->

<script src="{{ asset('frontend') }}/js/jquery-3.6.3.min.js"></script>
<script src="{{ asset('frontend') }}/js/plugin/jquery.magnific-popup.min.js"></script>
<script src="{{ asset('frontend') }}/js/plugin/owl.carousel.min.js"></script>
<script src="{{ asset('frontend') }}/js/custom.js"></script>


<script>
    function toggleMenu() {
        var menu = document.getElementById("navbarMenu");
        if (menu.style.display === "block") {
            menu.style.display = "none";
        } else {
            menu.style.display = "block";
        }
    }
</script>

<!-- whatsapp fixed icon start -->
    <script>
        function whatsapp() {
            document.getElementById("whatsapp_id").classList.toggle("whatsapp_toggle");
        }
        // function whatsapp(){
        //     document.getElementById("whatsapp_id").style.display = "none";
        // }
    </script>
<!-- whatsapp fixed icon end -->


</body>

</html>