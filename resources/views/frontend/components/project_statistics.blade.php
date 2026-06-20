<!-- ========== Project Statistics Area Start =========== -->

<section class="project_statistics_area">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="project_statistics_contents">
                    <ul>
                        <li>
                            <div class="project_statistics_content_number">
                                <h2>{{ $setting->completed_projects ?? 0 }}+</h2>
                            </div>
                            <div class="project_statistics_content_title">
                                <p>Completed Projects</p>
                            </div>
                        </li>
                        <li>
                            <div class="project_statistics_content_number">
                                <h2>{{ $setting->on_going_projects ?? 0 }}+</h2>
                            </div>
                            <div class="project_statistics_content_title">
                                <p>On Going Projects</p>
                            </div>
                        </li>
                        <li>
                            <div class="project_statistics_content_number">
                                <h2>{{ $setting->upcoming_projects ?? 0 }}+</h2>
                            </div>
                            <div class="project_statistics_content_title">
                                <p>Upcoming Projects</p>
                            </div>
                        </li>
                        <li>
                            <div class="project_statistics_content_number">
                                <h2>{{ $setting->units_hand_overed ?? 0 }}+</h2>
                            </div>
                            <div class="project_statistics_content_title">
                                <p> Units Handovered</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ========== Project Statistics Area End =========== -->
