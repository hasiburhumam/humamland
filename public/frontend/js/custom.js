


$('.gallerys').magnificPopup({
    type: 'image',
    delegate: 'a',
    gallery: {
        enabled: true
    }
});

$('.gallerys_two').magnificPopup({
    type: 'image',
    delegate: 'a',
    gallery: {
        enabled: true
    }
});


$('.banner_slider_active').owlCarousel({
	loop:true,
	margin:15,
	navText:['<i class="fa fa-angle-left"></i>','<i class="fa fa-angle-right"></i>'],
	nav:true,
	dots:false,
	responsive:{
			0:{
					items:1
			},
			480:{
					items:1
			},
			767:{
					items:1
			},
			992:{
					items:1
			},
			1200:{
					items:1
			}
	}
});

$('.gallery_active').owlCarousel({
	loop:true,
	margin:15,
	navText:['<i class="fa fa-angle-left"></i>','<i class="fa fa-angle-right"></i>'],
	nav:true,
	dots:false,
	responsive:{
			0:{
					items:2
			},
			480:{
					items:2
			},
			767:{
					items:3
			},
			992:{
					items:4
			},
			1200:{
					items:4
			}
	}
});


$('.management_active').owlCarousel({
	loop:true,
	margin:15,
	navText:['<i class="fa fa-angle-left"></i>','<i class="fa fa-angle-right"></i>'],
	nav:true,
	dots: false,
	responsive:{
			0:{
					items:1
			},
			480:{
					items:2
			},
			767:{
					items:3
			},
			992:{
					items:3
			},
			1200:{
					items:4
			}
	}
});






$('.review_active').owlCarousel({
	loop:true,
	margin:15,
	navText:['<i class="fa fa-angle-left"></i>', '<i class="fa fa-angle-right"></i>'],
	nav: true,
	dots: false,
	autoplay: false,
	responsive:{
			0:{
					items:1
			},
			480:{
					items:1
			},
			767:{
					items:3
			},
			992:{
					items:3
			},
			1200:{
					items:4
			}
	}
});




$('.inside_directors_active').owlCarousel({
	loop:true,
	margin:15,
	navText:['<i class="fa fa-angle-left"></i>','<i class="fa fa-angle-right"></i>'],
	nav:true,
	dots:false,
	autoplay: true,
	responsive:{
			0:{
					items:1
			},
			480:{
					items:2
			},
			767:{
					items:3
			},
			992:{
					items:3
			},
			1200:{
					items:4
			}
	}
});

