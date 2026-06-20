<!-- =====About House Start===== -->
<section class="about-house section_gap">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="side_title">
                    <h3>Our Proud Share Holders<div class="underline"><span></span></div> </h3>
                </div>
            </div>
                <div class="side_title">
                    <h5 class="text-center project-name">{{$data['project']->name}} 
                       
                    </h5>
                </div>
                <div class="container">
                    <div class="row gx-3 gy-3">
                        @foreach ($data['project']->project_director as $director)
                        <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                                <div class="management_item management_item_all">
                                    <div class="management_item_carve"></div>
                                    <div class="management_item_image " style="text-align: center">
                                        <img src="{{ asset('storage/' . $director->image) }}" alt="{{ $director->name }}">
                                    </div>
                                    <div class="management_item_text">
                                        <div class="management_item_name">
                                            <h6>{{ $director->name }}</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                    </div>
                    
                </div>
        </div>
    </div>
</section>
<!-- =====About House End===== -->
