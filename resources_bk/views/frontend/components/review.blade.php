<!-- =====Latest Project Start===== -->
<section class="gallery-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="side_title mb-3">
                    <h3>Review<div class="underline"><span></span></div></h3>
                </div>
            </div>
           
            <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="review_active owl-carousel">
                    @forelse ($data['reviews'] as $key=>$item)
                        <div class="gallery_item">
                            <iframe
                                src="{{$item->video}}"
                                style="border:none;overflow:hidden"
                                title="YouTube video player"
                                frameborder="0"
                                class="video_frame"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen
                            ></iframe>
                        </div>
                    @empty
                        <p>Data Not Found!</p>
                    @endforelse
                </div>
            </div>                
        </div>
    </div>
</section>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- =====Latest Project End===== -->










