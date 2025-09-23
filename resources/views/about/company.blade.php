@extends('layouts.main')
@section('content')
    <section class="page-title" style="background-image: url({{asset('data/banner/1.jpeg')}});">
		<div class="auto-container">
			<div class="title-outer text-center">
				<h1 class="title">About Us</h1>
				<ul class="page-breadcrumb">
					<li><a href="{{route('welcome')}}">Home</a></li>
					<li>About Us</li>
				</ul>
			</div>
		</div>
	</section>
    <section class="about-section-two pb-0">
        <div class="auto-container">
            <div class="row">
                <div class="content-column col-xl-6 col-lg-7 col-md-12 col-sm-12 order-lg-2 wow fadeInRight"
                    data-wow-delay="600ms">
                    <div class="inner-column">
                        <div class="sec-title">
                            <span class="sub-title">ABOUT US</span>
                            <h3 style="font-family:Verdana, Geneva, Tahoma, sans-serif;">Our Excellency for Your Fulfillment!
                            </h3>
                            <div class="text">
                                <span style="font-weight:bold; color:#062c6d">Grand Asia Force Company Limited</span> is a
                                top Myanmar employment agency, licensed by the Ministry of Labour (No. 222/2019). We
                                specialize in sourcing and training skilled workers, ensuring full legal compliance, and
                                offering post-employment support. With successful placements in Thailand, Japan, Singapore,
                                and Malaysia, we’re your trusted partner for fast, reliable recruitment solutions.
                            </div>

                            <ul class="list-style-three">
                                <li>Glorious</li>
                                <li>Accountable</li>
                                <li>Facilitative</li>
                            </ul>
                        </div>

                        <div class="content-box">

                            <div class="text" style="font-size: 16px;">
                                {{-- We are more than a recruitment agency,connecting the right people with the right job. 
								Acting as a bridge, we link talent with opportunities that truly fit. --}}
                                <br>
                            </div>


                            <div class="info-box">
                                <div class="icon">
                                    <i class="flaticon-cooperation"></i>
                                </div>
                                <h6 class="title">Trusted by Clients</h6>
                            </div>

                            <a href="" class="theme-btn btn-style-one">
                                <span class="btn-title">Read more....</span></a>
                        </div>
                    </div>
                </div>

                <!-- Image Column -->
                <div class="image-column col-xl-6 col-lg-5 col-md-12 col-sm-12">
                    <div class="inner-column style-two wow fadeInLeft">
                        <span class="icon-dots"></span>
                        <figure class="image-1 overlay-anim wow fadeInUp"><img src="{{ asset('data/about/2.jpeg') }}"
                                alt=""></figure>
                        <figure class="image-2 overlay-anim wow fadeInRight"><img src="{{ asset('data/about/1.webp') }}"
                                alt=""></figure>
                    </div>
                </div>
            </div>
        </div>
    </section>


   <section class="features-section-eight pt-0 pb-0">
        <div class="bg-layer"></div>
        <div class="container-fluid">
            <div class="row">

                <!-- Vision -->
                <div class="title-column col-md-6 col-lg-6 col-md-12 mb-4">
                    <div class="title-box ">
                        <h4 class="title" style="font-size: 22px; color:#fafafa;font-weight:bold;">Vision</h4>
                        <p style="text-align:start;color:#babdc2f5;font-size:14px;">
                            Our vision is to become a reputable overseas employment agency, sustaining growth through
                            quality recruitment services while diversifying into other sectors, and contributing to the
                            development of the country.

                        </p>
                        <figure class="image">
                            <img src="{{ asset('data/vision.png') }}" alt="Vision"
                                style="width: 100%; max-width: 300px; height: auto; object-fit: contain;">
                        </figure>
                    </div>
                </div>

                <!-- Mission -->
                <div class="title-column col-md-6 col-lg-6 col-md-12 mb-4">
                    <div class="title-box">
                        <h4 class="title" style="font-size: 22px;color:#fafafa; font-weight:bold;">Mission</h4>
                        <p style="text-align:start;color:#babdc2f5;font-size:14px;">
                            Our mission is to provide quality recruitment services for both candidates and clients, foster
                            sustainable company growth through diversified business, and contribute to reducing unemployment
                            and poverty.
                        </p>
                        <figure class="image">
                            <img src="{{ asset('data/vision.png') }}" alt="Mission"
                                style="width: 100%; max-width: 300px; height: auto; object-fit: contain;">
                        </figure>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="testimonial-section style-two pb-0">
		<div class="" ></div>
		<div class="anim-icons">
			<span class="icon icon-wide-map"></span>
		</div>
		<div class="auto-container">
			<div class="sec-title text-center light">
				<span class="sub-title" style="color:black">Clients feedbacks</span>
				<h2 style="color: black">What They’re Talking About.</h2>
			</div>
			<div class="carousel-outer">
				<div class="testimonial-carousel owl-carousel owl-theme">
					<!-- Testimonial Block -->
					<div class="testimonial-block">
						<div class="inner-box">
							
							<div class="content-box">
								<div class="text">
									<figure class="image">
										<img src="{{asset('data/company-license/1.png')}}" alt="" style="height:350px;width:250px;">
									</figure>
								</div>
								<br>
								<div class="info-box">
									<h5 class="name">Company Dica</h5>
									<span class="designation">Grand Asia Force Co.,Ltd</span>
								</div>
								<div class="rating"><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i></div>
							</div>
						</div>
					</div>

					<div class="testimonial-block">
						<div class="inner-box">
							
							<div class="content-box">
								<div class="text">
									<figure class="image">
										<img src="{{asset('data/company-license/2.png')}}" alt="" style="height:350px;width:250px;">
									</figure>
								</div>
								<br>
								<div class="info-box">
									<h5 class="name">Company License</h5>
									<span class="designation">Grand Asia Force Co.,Ltd</span>
								</div>
								<div class="rating"><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i></div>
							</div>
						</div>
					</div>

					<div class="testimonial-block">
						<div class="inner-box">
							
							<div class="content-box">
								<div class="text">
									<figure class="image">
										<img src="{{asset('data/company-license/3.png')}}" alt="" style="height:350px;width:250px;">
									</figure>
								</div>
								<br>
								<div class="info-box">
									<h5 class="name">Company License</h5>
									<span class="designation">Grand Asia Force Co.,Ltd</span>
								</div>
								<div class="rating"><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i></div>
							</div>
						</div>
					</div>

					<!-- Testimonial Block -->
					
				</div>
			</div>
		</div>
	</section>
    	<br><br>

        <style>
        .flex-container {
            display: flex;
            align-items: center;
            /* vertically center */
            justify-content: space-between;
            /* gap: 20px; */
        }

        .image-box img {
            max-width: 100%;
            height: auto;
            display: block;
        }

        .call-to-action {
            width: 1600px;
            /* keep your set width */
        }
    </style>
    

    <section class="gallery-section-two p-0">
        <div class="carousel-outer flex-container">

            <!-- Left image -->
            <div class="image-box">
                <img src="{{ asset('data/contact-g4.png') }}" alt="" style="width:500px;">
            </div>

            <!-- Right Call-to-Action -->
            <div class="call-to-action">
                <div class="auto-container">
                    <div class="inner-container">
                        <h5 class="title">Are you Looking for Law Applications Just Call us!</h5>
                        <a href="tel:+959750126100" class="info-btn">
                            <i class="fa fa-phone"></i> (+959) 750 126100
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </section>
    
@endsection
