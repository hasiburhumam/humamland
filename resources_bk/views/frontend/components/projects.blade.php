<!-- =====Latest Project Start===== -->
<section class="latest_project section_gap">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="side_title mb-4">
                    <h3>Our Latest Project <div class="underline"><span></span></div></h3>
                </div>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                {{-- <div class="tabs-area">
                    <ul class="mb-3 nav nav-pills unorder_list" id="pills-tab" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill"
                                data-bs-target="#pills-home"style="color:#444"><b>ALL</b></button>
                        </li>
                        @foreach ($data['category'] as $item)
                            <li class="nav-item">
                                <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill"
                                    data-bs-target="#pills-dynamic-{{ $item->id }}"style="color:#444"><b>{{ $item->name }}</b></button>
                            </li>
                        @endforeach

                    </ul>
                </div> --}}


                <div class="tab-content" id="pills-tabContent">
                    <div class="tab-pane fade show active" id="pills-home" role="tabpanel"
                        aria-labelledby="pills-home-tab" tabindex="0">
                        <div class="all-img-tabs">
                            <div class="row gx-1 gy-1">
                                <!--============ Our Gallery Area Start ============-->
                                <section class="gallery-area section_padding">
                                    <!-- section heading end -->
                                    <div class="container section_top_space">
                                        {{-- <div class="row gy-4 gallerys"> --}}
                                        <div class="row gy-4">
                                            @foreach ($data['project'] as $item)
                                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-6">
                                                    <div class="gallery-box">
                                                        <a href="{{ route('project_details', $item->id ) }}"
                                                            target="_blank">
                                                            <img src="{{ asset('storage/' . $item->image) }}">
                                                        </a>
                                                    </div>
                                                    <p class="latest_project_name">{{$item->name}}</p>
                                                </div>
                                            @endforeach

                                        </div><!-- row end -->
                                    </div><!-- container end -->
                                </section>
                                <!--============ Our Gallery Area End ============-->
                            </div>
                        </div>
                    </div>

                    @foreach ($data['category'] as $item)
                        <div class="tab-pane fade" id="pills-dynamic-{{ $item->id }}" role="tabpanel"
                            aria-labelledby="pills-profile-tab" tabindex="0">
                            <div class="flat-tabs">
                                <div class="row gx-1 gy-1">
                                    <!--============ Our Gallery Area Start ============-->
                                    <section class="gallery-area section_padding">
                                        <!-- section heading end -->
                                        <div class="container section_top_space">
                                            <div class="row gy-4 gallerys">
                                                @php

                                                    $project_list = DB::table('projects')
                                                        ->where('category_id', $item->id)
                                                        ->orderBy('id', 'DESC')
                                                        ->get();
                                                @endphp
                                                @forelse ($project_list as $item)
                                                    <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 col-6">
                                                        <div class="gallery-box">
                                                            <a href="{{ asset('storage/' . $item->image) }}"
                                                                target="_blank">
                                                                <img src="{{ asset('storage/' . $item->image) }}">
                                                            </a>
                                                        </div>
                                                        <p class="latest_project_name">{{$item->name}}</p>
                                                    </div>
                                                @empty
                                                    <p style="text-align: center; color:red">Project Not Found!</p>
                                                @endforelse


                                                <!-- col end -->
                                            </div><!-- row end -->
                                        </div><!-- container end -->
                                    </section>
                                    <!--============ Our Gallery Area End ============-->

                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>
        </div>
    </div>
</section>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- =====Latest Project End===== -->
