<!-- =====About House Start===== -->
<section class="about-house section_gap">
    <div class="container">

        @if ($data['component'] == 'home')
            <div class="row">
                <div class="col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="about-house-img">
                        <img src="{{ asset('storage/' . $data['projectDetails']->image) }}" alt="contact-img">
                    </div>
                </div>
                <div class="col-lg-6 col-md-12 col-sm-12 col-12">
                    <div class="about-house-explain">
                        <h3>{{ $data['projectDetails']->name }}</h3>
                        <p>{!! Str::limit($data['projectDetails']->description, 1000) !!}</p>

                        <a href="{{ route('about_us') }}" class="read__more">Read More...</a>
                    </div>
                </div>
            </div>
        @else
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="about-house-img about-page">
                        <img src="{{ asset('storage/' . $data['projectDetails']->image) }}" alt="contact-img">
                    </div>
                </div>
                @php
                    $soldShare = App\Models\ProjectDirector::where('project_id', $data['projectDetails']->id)->sum(
                        'share_qty',
                    );
                    $unSold = $data['projectDetails']->share_qty - $soldShare;
                @endphp
                <div class="col-lg-12 col-md-12 col-sm-12 col-12" style="margin-top: 20px">
                    <div class="about-house-explain">
                        <h3>{{ $data['projectDetails']->name }}</h3>
                        <p class="mt-4">{!! $data['projectDetails']->description !!}</p>
                        <p class="mb-4"></p>
                        {{-- <p><span class="total_share">Total Share:</span> {{ $data['projectDetails']->share_qty }}</p>
                        <p><span class="total_share">Total Sold:</span> {{ $soldShare }}</p>
                        <p><span class="total_share">Total Unsold:</span> {{ $unSold }}</p> --}}
                    </div>

                    <div class="project_statistics_contents">
                        <ul>
                            {{-- <li>
                                <div class="project_statistics_content_number">
                                    <h2>{{ $setting->completed_projects ?? 0 }}+</h2>
                                </div>
                                <div class="project_statistics_content_title">
                                    <p>Completed Projects</p>
                                </div>
                            </li> --}}
                            <li>
                                <div class="project_statistics_content_number">
                                    <h2>{{ $data['projectDetails']->share_qty ?? 0 }}</h2>
                                </div>
                                <div class="project_statistics_content_title">
                                    <p>Total Share</p>
                                </div>
                            </li>
                            <li>
                                <div class="project_statistics_content_number">
                                    <h2>{{ $soldShare ?? 0 }}</h2>
                                </div>
                                <div class="project_statistics_content_title">
                                    <p>Total Sold</p>
                                </div>
                            </li>
                            <li>
                                <div class="project_statistics_content_number">
                                    <h2>{{ $unSold ?? 0 }}</h2>
                                </div>
                                <div class="project_statistics_content_title">
                                    <p>Total Unsold</p>
                                </div>
                            </li>
                        </ul>
                    </div>

                </div>
            </div>
        @endif


    </div>
</section>
<!-- =====About House End===== -->
