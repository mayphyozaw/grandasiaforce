@extends('layouts.main')
@section('content')
    <section class="page-title" style="background-image: url({{asset('data/banner/1.jpeg')}});">
		<div class="auto-container">
			<div class="title-outer text-center">
				<h1 class="title">Contact Us</h1>
				<ul class="page-breadcrumb">
					<li><a href="{{route('welcome')}}">Home</a></li>
					<li>Contact</li>
				</ul>
			</div>
		</div>
	</section>
	   
    <section class="countries-section" hidden>
		<div class="auto-container">
			<div class="bg-layer" style="background-image: url({{asset('assets/images/icons/bg-shape-3.png')}})"></div>

			<div class="sec-title text-center">
				<span class="sub-title">COUNTRIES WE OFFER</span>
				<h2>Countries We Support <br>for Immigration.</h2>
			</div>

			<div class="banner-box-three mb-0">
				<div class="inner-box">
					<div class="title-column" style="display: flex; align-items: center;">
						<figure class="image overlay-anim"><img src="{{asset('data/contact/whatsapp.jpg')}}" alt="" style="width:100px;"></figure>
                        <figure class="image overlay-anim"><img src="{{asset('data/contact/line.jpg')}}" alt="" style="width:100px;"></figure>
                    </div>
						<div class="text">
                            <h4 class="title">
                                Mr. Thaung Win Htay
                            <span style="font-family:var(--text-font); font-size: 16px; color:#73787d">htay.t@grandasiaforce-gaf.com</span><br>
                            <span style="font-family:var(--text-font); font-size: 16px; color:#73787d">Myanmar: +959 7501 26100</span><br>
                            <span style="font-family:var(--text-font); font-size: 16px; color:#73787d">Thai: +669 4296 6106</span><br>
                            <span style="font-family:var(--text-font); font-size: 16px; color:#73787d">Line ID: winhtay36</span>
                            </h4>
                        </div>
                        
				
					<div class="text-column">
						<div class="text">
                            <h4 class="title">
                                Mr Naing Win Tun
                            <span style="font-family:var(--text-font); font-size: 16px; color:#73787d">tun.n@grandasiaforce-gaf.com</span><br>
                            <span style="font-family:var(--text-font); font-size: 16px; color:#73787d">Myanmar: +959 7771 85588</span><br>
                            <span style="font-family:var(--text-font); font-size: 16px; color:#73787d">Thai: 0831506077</span><br>
                            <span style="font-family:var(--text-font); font-size: 16px; color:#73787d">Line ID: 0900104512</span>
                            </h4>
                        </div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<section class="contact-details"> 
    
		<div class="container ">
			<div class="row">
				<div class="col-xl-7 col-lg-6">
					<div class="sec-title">
						<span class="sub-title">Send us email</span>
						<h2>Feel free to write</h2>
					</div>
					<!-- Contact Form -->
					<form id="create"  action="{{route('contact.store')}}" method="post">
                        @csrf
						<div class="row">
							<div class="col-sm-6">
								<div class="mb-3">
									<input name="name" class="form-control" type="text" placeholder="Enter Name">
								</div>
							</div>
							<div class="col-sm-6">
								<div class="mb-3">
									<input name="email" class="form-control required email" type="email" placeholder="Enter Email">
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-sm-6">
								<div class="mb-3">
									<input name="subject" class="form-control required" type="text" placeholder="Enter Subject">
								</div>
							</div>
							<div class="col-sm-6">
								<div class="mb-3">
									<input name="phone" class="form-control" type="text" placeholder="Enter Phone">
								</div>
							</div>
						</div>
						<div class="mb-3">
							<textarea name="message" class="form-control required" rows="7" placeholder="Enter Message"></textarea>
						</div>
						<div class="mb-5">
							<input name="form_botcheck" class="form-control" type="hidden" value="" />
							<button type="submit" class="theme-btn btn-sm btn-style-two mb-3 mb-sm-0" data-loading-text="Please wait..."><span class="btn-title">Send message</span></button>
						</div>
					</form>
					<!-- Contact Form Validation-->
				</div>
				<div class="col-xl-5 col-lg-6">
					<div class="contact-details__right">
						<div class="sec-title">
							<span class="sub-title">Need any help?</span>
							<h2>Get in touch with us</h2>
							<div class="text">Lorem ipsum is simply free text available dolor sit amet consectetur notted adipisicing elit sed do eiusmod tempor incididunt simply dolore magna.</div>
						</div>
						<ul class="list-unstyled contact-details__info">
							<li class="d-block d-sm-flex align-items-sm-center ">
								<div class="icon">
									<span class="far fa-phone-plus"></span>
								</div>
								<div class="text ml-xs--0 mt-xs-10">
									<h6>Have any question?</h6>
									<a href="tel:+959 750 126100"><span>Free</span> +(959) 750 126100</a>
								</div>
							</li>
							<li class="d-block d-sm-flex align-items-sm-center ">
								<div class="icon">
									<span class="far fa-envelope fa-fw"></span>
								</div>
								<div class="text ml-xs--0 mt-xs-10">
									<h6>Write email</h6>
									<a href=""><span class="__cf_email__" data-cfemail="" style="font-size:16px;">grandasiaforce.gaf@gmail.com</span></a>
								</div>
							</li>
							<li class="d-block d-sm-flex align-items-sm-center ">
								<div class="icon">
									<span class="far fa-location-dot fa-fw"></span>
								</div>
								<div class="text ml-xs--0 mt-xs-10">
									<h6>Visit anytime</h6>
									<span style="font-size:16px;">No.828, Room-A, 1<sup>st</sup> Floor, U Wisara Road, <br>North Dagon Township, Yangon, Myanmar.</span>
								</div>
							</li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</section>

    <section class="map-section">
        <iframe  class="map w-100" src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d3818.122392506046!2d96.177614!3d16.869839!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30c1937c8b0f3641%3A0x35627d86e6a39d70!2sGrand%20Asia%20Force%20Co.%2C%20Ltd.!5e0!3m2!1sen!2sus!4v1758535374633!5m2!1sen!2sus" height="600" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
        </iframe>
		
	</section>
    
    <section class="talk-three-area" style="background-image: url({{asset('assets/images/background/bg9.jpg')}});background-color:rgba(255, 255, 255, 0.6980392157);backdrop-filter:blur(10px);" hidden>
		<div class="row g-0 justify-content-end">
            <div class="col-xl-5 col-lg-6">
					<div class="talk-three__form pt-120 pb-120">
						<div class="section-header mb-50">
							<span class="sub-title">Need any help?</span>
							<h2>Get in touch with us</h2>
							<div class="text">Lorem ipsum is simply free text available dolor sit amet consectetur notted adipisicing elit sed do eiusmod tempor incididunt simply dolore magna.</div>
						</div>
						<ul class="list-unstyled contact-details__info">
							<li class="d-block d-sm-flex align-items-sm-center ">
								<div class="icon">
									<span class="far fa-phone-plus"></span>
								</div>
								<div class="text ml-xs--0 mt-xs-10">
									<h6>Have any question?</h6>
									<a href="tel:980089850"><span>Free</span> +92 (020)-9850</a>
								</div>
							</li>
							<li class="d-block d-sm-flex align-items-sm-center ">
								<div class="icon">
									<span class="far fa-envelope fa-fw"></span>
								</div>
								<div class="text ml-xs--0 mt-xs-10">
									<h6>Write email</h6>
									<a href="https://html.kodesolution.com/cdn-cgi/l/email-protection#8ce2e9e9e8e4e9e0fcccefe3e1fcede2f5a2efe3e1"><span class="__cf_email__" data-cfemail="d0beb5b5b4b8b5bca090b3bfbda0b1bea9feb3bfbd">[email&#160;protected]</span></a>
								</div>
							</li>
							<li class="d-block d-sm-flex align-items-sm-center ">
								<div class="icon">
									<span class="far fa-location-dot fa-fw"></span>
								</div>
								<div class="text ml-xs--0 mt-xs-10">
									<h6>Visit anytime</h6>
									<span>66 broklyn golden street. New York</span>
								</div>
							</li>
						</ul>
					</div>
			</div>
			<div class="col-xl-7 col-lg-6">
				<div class="talk-three__form pt-120 pb-120">
					<div class="section-header mb-50">
						<h2 class="wow splt-txt" data-splitting>Call us for any inquiry and <br> get in touch with us </h2>
					</div>
					<form action="#0">
						<div class="row g-4">
							<div class="col-sm-6">
								<input class="rounded-0" type="text" placeholder="Your Name">
							</div>
							<div class="col-sm-6">
								<input class="rounded-0" type="email" placeholder="Email Address">
							</div>
							<div class="col-sm-6">
								<input class="rounded-0" type="text" placeholder="Phone">
							</div>
							<div class="col-sm-6">
								<input class="rounded-0" type="text" placeholder="Type Service Name">
							</div>
						</div>
						<textarea class="mt-4 rounded-0" name="masage" id="masage" placeholder="Write a Message"></textarea>
						<button class="theme-btn btn-style-one mt-30">Submit Now <i class="ml-10 fa-light fa-arrow-up-right"></i></button>
					</form>
				</div>
			</div>
            
		</div>
	</section>


    


@endsection

