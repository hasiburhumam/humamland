<!-- =====Managing Commity Start===== -->
<section class="managing_committee section_gap">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="side_title mb-3">
                    <h3>Management<div class="underline reunderline"><span></span></div>
                    </h3>
                </div>
            </div>
            <div class="management_active owl-carousel">
                @forelse ($data['managingTeam'] as $item)
                    {{-- <div class="managing_committee_card card">
                        <div class="inside_managing_card">
                            <div class="managing_committee_card_design"></div>
                            <div class="managing_card_img">
                                <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}">
                            </div>    
                            <div class="managing_committee_name_and_post">
                                <h6>{{ $item->name }}</h6>
                                <p>{{ $item->designation }}</p>
                            </div>
                        </div>                       
                    </div> --}}
                    <div class="management_item">
                        <div class="management_item_carve"></div>
                        <div class="management_item_image">
                            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}">
                        </div>
                        <div class="management_item_text">
                            <div class="management_item_name">
                                <h6>{{ $item->name }}</h6>
                            </div>
                            <div class="management_item_designation">
                                <p>{{ $item->designation }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <p>Data Not Found!</p>
                @endforelse
            </div>
            {{-- @forelse ($data['managingTeam'] as $item)
                <div class="col-lg-3 col-md-4 col-sm-6 col-12 padding_576">
                    <div class="managing_committee_card card">
                        <div class="inside_managing_card">
                            <div class="managing_committee_card_design"></div>
                            <div class="managing_card_img">
                                <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}">
                            </div>    
                            <div class="managing_committee_name_and_post">
                                <h6>{{ $item->name }}</h6>
                                <p>{{ $item->designation }}</p>
                            </div>
                        </div>                       
                    </div>
                </div>
            @empty
                <p>Data Not Found!</p>
            @endforelse --}}
        </div>
    </div>
</section>
<!-- =====Managing Commity End===== -->
