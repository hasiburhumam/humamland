<!-- =====Latest Project Start===== -->
<section class="gallery-section new_c_a section_gap">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="side_title mb-3">
                    <h3>Gallery<div class="underline"><span></span></div>
                    </h3>
                </div>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                <div class="gallery_active owl-carousel">
                    @forelse ($data['galleries'] as $item)
                        <div class="gallery_item">
                        <div class="gallery-box gallerys_two">
                            <a href="{{ asset('storage/' . $item->image) }}"
                                target="_blank">
                                <img src="{{ asset('storage/' . $item->image) }}">
                            </a>
                        </div>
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
