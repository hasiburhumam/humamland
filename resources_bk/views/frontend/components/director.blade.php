
<!-- =====Managing Commity Start===== -->
<section class="managing_committee">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="side_title">
                <h3>Our Proud Share Holders   <div class="underline"><span></span></div>  </h3>
                </div>
            </div>
            @foreach ($data['project'] as $item)
                <div class="side_title">
                    <h5 class="text-center project-name">{{$item->name}} 
                         
                    </h5>

                </div>
                <div class="inside_directors_active owl-carousel">
                    @foreach ($item->project_director as $director)
                        <div class="management_item">
                            <div class="management_item_carve"></div>
                            <div class="management_item_image">
                                <img src="{{ asset('storage/' . $director->image) }}" alt="{{ $director->name }}">
                            </div>
                            <div class="management_item_text">
                                <div class="management_item_name">
                                    <h6>{{ $director->name }}</h6>
                                </div>
                                <div class="management_item_name">
                                    <p>{{ $director->designation }}</p>
                                </div>
                                {{-- <div class="management_item_designation">
                                    <p>{{ $item->project ? $item->project->name : 'not assign' }}</p>
                                </div> --}}
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- <a href="{{ route('director-all', $item->id) }}" class="see_all">See All</a> --}}
                <div class="member__button">
                    <a href="{{ route('director-all', $item->id) }}" class="member_btn_link">
                        See All Member
                    </a>
                </div>

            @endforeach
        </div>
    </div>
</section>
<!-- =====Managing Commity End===== -->
