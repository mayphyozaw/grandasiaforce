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
    
@endsection

