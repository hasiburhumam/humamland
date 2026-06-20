@extends('frontend.master')
@section('content')
    <!-- =====contact section start===== -->
    <section class="my-5 contact_section">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                    @if(session()->has('message'))
                        <div class="alert alert-success text-center text-bold">
                            {{ session()->get('message') }}
                        </div>
                    @endif
                    <div class="contact_input">
                        <form action="{{ route('contact-form-submit') }}" method="post">
                            @csrf
                            <label for="name"><b>Full Name:</b></label><br>
                            <input type="text" name="name" value="{{ old('name') }}"
                                placeholder="Enter Your Full Name"  style="width: 100%; padding: 5px 10px;">
                            @error('name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                            <br><br>

                            <label for="number"><b>Mobile Number:</b></label><br>
                            <input type="number" name="phone" value="{{ old('phone') }}"
                                placeholder="Enter Your Mobile Number"  style="width: 100%; padding: 5px 10px;">
                            @error('phone')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                            <br><br>

                            <label for="email"><b>Email Address:</b></label><br>
                            <input type="email" name="email" value="{{ old('email') }}" placeholder="Enter Your Email"
                                 style="width: 100%; padding: 5px 10px;">
                            @error('email')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                            <br><br>


                            <label for="email"><b>Present Address:</b></label><br>
                            <input type="text" name="address" value="{{ old('address') }}" placeholder="Enter Your Address"
                                 style="width: 100%; padding: 5px 10px;">
                            @error('address')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                            <br><br>



                            <label for="message"><b>Your Message:</b></label><br>
                            <textarea class="p-2" name="message" placeholder="Enter Your Message" cols="40" rows="5">{{ old('message') }}</textarea>
                            @error('message')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                            <br><br>

                            <input type="submit" value="Send Message"
                                style="padding:10px 20px; border:none;color:#444;font-weight: bold;">
                        </form>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12 col-12">
                    <div class="contact_img">
                        {{-- <img src="{{ asset('frontend') }}/images/contact-img/bg.jpeg" alt="img" style="width: 100%;"> --}}
                        <img src="{{ asset('storage/' . $data['last_project']->image) }}" alt="{{ $data['last_project']->name }}" width="100%">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- =====contact section end===== -->
@endsection

