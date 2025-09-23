@extends('layouts.main')
@section('content')
    <section class="features-section-seven">
        <div class="row g-0">
            <div class="feature-block-five col-xl-4 col-md-6 col-sm-12 wow fadeInUp" data-wow-delay="400ms">
                <div class="inner-box ">
                    <div class="content-box">
                        <i class="icon flaticon-form"></i>
                        <span class="sub-title">Visa & OWIC Registration</span>
                        <h5 class="title"><a href="page-contact.html">Seamless Visa & OWIC</a></h5>
                    </div>
                </div>
            </div>

            <div class="feature-block-five col-xl-4 col-md-6 col-sm-12 wow fadeInUp" data-wow-delay="400ms">
                <div class="inner-box ">
                    <div class="content-box">
                        <i class="icon flaticon-interview-1"></i>
                        <span class="sub-title">Join Our Teams</span>
                        <h5 class="title"><a href="page-contact.html">Let’s Work Together.</a></h5>
                    </div>
                </div>
            </div>

            <div class="feature-block-five col-xl-4 col-md-6 col-sm-12 wow fadeInUp" data-wow-delay="400ms">
                <div class="inner-box ">
                    <div class="content-box">
                        <i class="icon flaticon-documents"></i>
                        <span class="sub-title">Documentations</span>
                        <h5 class="title"><a href="page-contact.html">Submission Files</a></h5>
                    </div>
                </div>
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
                            <h3 style="font-family:Verdana, Geneva, Tahoma, sans-serif;">Our Excellency for Your
                                Fulfillment!</h3>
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





    {{-- Vision/Mission --}}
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


    {{-- Country We Serve --}}

    <section class="countries-section-three py-5">
        <div class="anim-icons">
            <span class="icon icon-object-1"></span>
        </div>
        <div class="outer-box pt-0">
            <div class="auto-container">
                <div class="sec-title text-center">
                    <span class="sub-title">Countries we offer</span>
                    <h2>Countries We Support <br>for Immigration.</h2>
                </div>
                <!--  Countries Carousel -->
                <div class="row">
                    <!-- Country Block Three-->
                    <div class="country-block-three col-lg-4 col-md-6 col-sm-12">
                        <div class="inner-box">
                            <div class="content">
                                <div class="flag"><img src="{{ asset('data/countries_flag/thai.png') }}" alt="">
                                </div>
                                <h5 class="title"><a href="">Thailand</a></h5>
                                <div class="text">Fusce pretium sem eget mattis</div>
                            </div>
                        </div>
                    </div>
                    <!-- Country Block Three-->
                    <div class="country-block-three col-lg-4 col-md-6 col-sm-12">
                        <div class="inner-box">
                            <div class="content">
                                <div class="flag"><img src="{{ asset('data/countries_flag/jp.png') }}" alt="">
                                </div>
                                <h5 class="title"><a href="">Japan</a></h5>
                                <div class="text">Fusce pretium sem eget mattis</div>
                            </div>
                        </div>
                    </div>

                    <div class="country-block-three col-lg-4 col-md-6 col-sm-12">
                        <div class="inner-box">
                            <div class="content">
                                <div class="flag"><img src="{{ asset('data/countries_flag/malay.png') }}"
                                        alt=""></div>
                                <h5 class="title"><a href="">Malaysia</a></h5>
                                <div class="text">Fusce pretium sem eget mattis</div>
                            </div>
                        </div>
                    </div>



                    <div class="bottom-text">
                        <div class="inner">Top Rated By <span>Customers & Immigration Law Firms</span> With 100% Success
                        </div> <a href="page-about.html" class="theme-btn btn-style-one bg-theme-color2"><span
                                class="btn-title">Explore now</span></a>
                    </div>
                </div>
            </div>
    </section>

    <section class="countries-section">
        <div class="container">
            <div class="bg-layer" style="background-image: url({{ asset('assets/images/icons/bg-shape-3.png') }})"></div>

            <div class="sec-title text-center">
                <span class="sub-title">COUNTRIES WE OFFER</span>
                <h2>Countries We Support <br>for Immigration.</h2>
            </div>

            <div class="carousel-outer">
                <!-- Countries Carousel -->
                <div class="countries-carousel owl-carousel owl-theme">
                    <!-- Country Block -->
                    <div class="country-block">
                        <div class="inner-box">
                            <div class="image-box">
                                <figure class="image">
                                    <a href="{{ asset('data/countries_flag/thai-country.png') }}" class="lightbox-image">
                                        <img src="{{ asset('data/countries_flag/thai-country.png') }}" alt="">
                                    </a>
                                </figure>
                            </div>
                            <div class="content-box">
                                <div class="flag"><img src="{{ asset('data/countries_flag/thai.png') }}"
                                        alt=""></div>
                                <h5 class="title"><a href="#">Thailand</a></h5>
                                <div class="text">Fusce pretium sem ism the eget mattis.</div>
                            </div>
                        </div>
                    </div>

                    <!-- Country Block -->
                    <div class="country-block">
                        <div class="inner-box">
                            <div class="image-box">
                                <figure class="image"><a href="{{ asset('data/countries_flag/jp-country.png') }}"
                                        class="lightbox-image">
                                        <img src="{{ asset('data/countries_flag/jp-country.png') }}" alt=""></a>
                                </figure>
                            </div>
                            <div class="content-box">
                                <div class="flag"><img src="{{ asset('data/countries_flag/jp.png') }}" alt="">
                                </div>
                                <h5 class="title"><a href="#">Japan</a></h5>
                                <div class="text">Fusce pretium sem ism the eget mattis.</div>
                            </div>
                        </div>
                    </div>

                    <!-- Country Block -->
                    <div class="country-block">
                        <div class="inner-box">
                            <div class="image-box">
                                <figure class="image">
                                    <a href="{{ asset('data/countries_flag/m-country.png') }}" class="lightbox-image">
                                        <img src="{{ asset('data/countries_flag/m-country.png') }}" alt=""></a>
                                </figure>
                            </div>
                            <div class="content-box">
                                <div class="flag"><img src="{{ asset('data/countries_flag/malay.png') }}"
                                        alt=""></div>
                                <h5 class="title"><a href="#">Malaysia</a></h5>
                                <div class="text">Fusce pretium sem ism the eget mattis.</div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="banner-box-three mb-0">
                <div class="inner-box">

                    <div class="text-center">
                        <h4 class="title" style="font-family:var(--text-font);align-items:center">
                            Mr. Thaung Win Htay <br>
                            <span
                                style="font-family:var(--text-font); font-size: 16px; color:#73787d">htay.t@grandasiaforce-gaf.com</span><br>
                            <span style="font-family:var(--text-font); font-size: 16px; color:#73787d">Myanmar: +959 7501
                                26100</span><br>
                            <span style="font-family:var(--text-font); font-size: 16px; color:#73787d">Thai: +669 4296
                                6106</span><br>
                            <span style="font-family:var(--text-font); font-size: 16px; color:#73787d">Line ID:
                                winhtay36</span>
                        </h4>
                    </div>

                    <div class="text-center" style="display: flex; gap:20px; justify-content: center;">
                        <figure class="image overlay-anim"><img src="{{ asset('data/contact/whatsapp.jpg') }}"
                                alt="" style="width:100px;"></figure>
                        <figure class="image overlay-anim"><img src="{{ asset('data/contact/line.jpg') }}"
                                alt="" style="width:100px;"></figure>
                    </div><br>
                    <div class="text-center">
                        <h4 class="title" style="font-family:var(--text-font);align-items:center">
                            Mr Naing Win Tun <br>
                            <span
                                style="font-family:var(--text-font); font-size: 16px; color:#73787d">tun.n@grandasiaforce-gaf.com</span><br>
                            <span style="font-family:var(--text-font); font-size: 16px; color:#73787d">Myanmar: +959 7771
                                85588</span><br>
                            <span style="font-family:var(--text-font); font-size: 16px; color:#73787d">Thai:
                                0831506077</span><br>
                            <span style="font-family:var(--text-font); font-size: 16px; color:#73787d">Line ID:
                                0900104512</span>
                        </h4>
                    </div>

                    <div class="text-column" hidden>
                        <div class="text">
                            <h4 class="title">
                                Mr Naing Win Tun
                                <span
                                    style="font-family:var(--text-font); font-size: 16px; color:#73787d">tun.n@grandasiaforce-gaf.com</span><br>
                                <span style="font-family:var(--text-font); font-size: 16px; color:#73787d">Myanmar: +959
                                    7771 85588</span><br>
                                <span style="font-family:var(--text-font); font-size: 16px; color:#73787d">Thai:
                                    0831506077</span><br>
                                <span style="font-family:var(--text-font); font-size: 16px; color:#73787d">Line ID:
                                    0900104512</span>
                            </h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- background-color:#132130 --}}
    <section class="features-section">
        <div class="bg-layer"></div>
        <div class="auto-container">
            <div class="row">
                <!-- Content Column -->
                <div class="content-column col-lg-6 col-md-12">
                    <div class="inner-column wow fadeInRight">
                        <div class="sec-title light">
                            <span class="sub-title">OUR SERVICES</span>
                            <h2 style="font-family:var(--text-font)">What We offer the Job Opportunities</h2>
                            <div class="text">
                                Job Opportunities for Candidates to work other countries.
                            </div>
                        </div>

                        <div class="info-box">

                            <a href="#" class="theme-btn btn-style-one hover-white"><span class="btn-title">GET
                                    ASSISTANCE</span></a>
                        </div>
                    </div>
                </div>

                <!-- Features Column -->
                <div class="features-column col-lg-6 col-md-12 col-sm-12">
                    <div class="inner-column wow fadeInLeft">
                        <div class="row gx-3">
                            <!-- Feature Block -->
                            <div class="feature-block col-sm-6">
                                <div class="inner-box">
                                    <div class="content"> <i class="icon flaticon-job-interview"></i>
                                        <h5 class="title" style="font-family:var(--text-font)">Manufacturing</h5>
                                    </div>
                                </div>
                            </div>
                            <!-- Feature Block -->
                            <div class="feature-block col-sm-6">
                                <div class="inner-box">
                                    <div class="content"> <i class="icon flaticon-documents"></i>
                                        <h5 class="title" style="font-family:var(--text-font)">Electronics</h5>
                                    </div>
                                </div>
                            </div>
                            <!-- Feature Block -->
                            <div class="feature-block col-sm-6">
                                <div class="inner-box">
                                    <div class="content"> <i class="icon flaticon-law-courthouse"></i>
                                        <h5 class="title" style="font-family:var(--text-font)">Construction</h5>
                                    </div>
                                </div>
                            </div>
                            <!-- Feature Block -->
                            <div class="feature-block col-sm-6">
                                <div class="inner-box">
                                    <div class="content"> <i class="icon flaticon-job-interview"></i>
                                        <h5 class="title" style="font-family:var(--text-font)">Factory</h5>
                                    </div>
                                </div>
                            </div>
                            <!-- Feature Block -->
                            <div class="feature-block col-sm-6">
                                <div class="inner-box">
                                    <div class="content"> <i class="icon flaticon-law-lawyer-1"></i>
                                        <h5 class="title" style="font-family:var(--text-font)">Agriculture</h5>
                                    </div>
                                </div>
                            </div>
                            <!-- Feature Block -->
                            <div class="feature-block col-sm-6">
                                <div class="inner-box">
                                    <div class="content"> <i class="icon flaticon-law-judge-2"></i>
                                        <h5 class="title" style="font-family:var(--text-font)">Cleaning</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section class="testimonial-section style-two pt-10 pb-0" hidden>
        <div class="bg-layer style-two"></div>
        <div class="anim-icons">
            <span class="icon icon-wide-map"></span>
        </div>
        <div class="auto-container">
            <div class="carousel-outer">
                <div class="testimonial-carousel owl-carousel owl-theme">
                    <!-- Testimonial Block -->
                    <div class="testimonial-block">
                        <div class="inner-box">

                            <div class="content-box">
                                <div class="text">
                                    <figure class="image">
                                        <img src="{{ asset('data/company-license/1.png') }}" alt=""
                                            style="height:350px;width:250px;">
                                    </figure>
                                </div>
                                <br>
                                <div class="info-box">
                                    <h5 class="name">Company Dica</h5>
                                    <span class="designation">Grand Asia Force Co.,Ltd</span>
                                </div>
                                <div class="rating"><i class="fa fa-star"></i><i class="fa fa-star"></i><i
                                        class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i></div>
                            </div>
                        </div>
                    </div>

                    <!-- Testimonial Block -->
                    <div class="testimonial-block">
                        <div class="inner-box">

                            <div class="content-box">
                                <div class="text">
                                    <figure class="image">
                                        <img src="{{ asset('data/company-license/2.png') }}" alt=""
                                            style="height:350px;width:250px;">
                                    </figure>
                                </div>
                                <br>
                                <div class="info-box">
                                    <h5 class="name">Company License</h5>
                                    <span class="designation">Grand Asia Force Co.,Ltd</span>
                                </div>
                                <div class="rating"><i class="fa fa-star"></i><i class="fa fa-star"></i><i
                                        class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i></div>
                            </div>
                        </div>
                    </div>
                    <!-- Testimonial Block -->
                    <div class="testimonial-block">
                        <div class="inner-box">

                            <div class="content-box">
                                <div class="text">
                                    <figure class="image">
                                        <img src="{{ asset('data/company-license/3.png') }}" alt=""
                                            style="height:350px;width:250px;">
                                    </figure>
                                </div>
                                <br>
                                <div class="info-box">
                                    <h5 class="name">Company License</h5>
                                    <span class="designation">Grand Asia Force Co.,Ltd</span>
                                </div>
                                <div class="rating"><i class="fa fa-star"></i><i class="fa fa-star"></i><i
                                        class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <br><br>

   

    {{-- Activities --}}
    <section class="news-section">
        <div class="auto-container">
            <div class="sec-title text-center">

                <span class="sub-title">From Grand Asia Force Co.,Ltd </span>
                <h2 style="font-family: Noto Sans, sans-serif">Recent Activities</h2>
            </div>
            <div class="row">
                @foreach ($activities as $activitie)
                    @php
                        $values = explode(',', $activitie->gallery);
                    @endphp
                    @foreach ($values as $photo)
                        <div class="news-block col-lg-4 col-md-6 col-sm-12 wow fadeInUp">
                            <div class="inner-box">
                                <div class="image-box">
                                    <figure class="image"><a href="#">
                                            <img src="{{ $photo }}" alt="Grand Asia Force Co.,Ltd"></a>
                                    </figure>
                                    <span class="date">
                                        {{ $activitie->subtitle ?? '' }}
                                    </span>
                                </div>
                                <div class="content-box">
                                    <ul class="post-info">
                                        <li><i class="fa fa-user-circle"></i> by Admin</li>
                                    </ul>
                                    <h4 class="title"><a href="#" style="font-family: Noto Sans, sans-serif">
                                            {{ $activitie->title ?? '' }}
                                        </a>
                                    </h4>
                                    <p style="font-size:14px;">
                                        {!! $activitie->description ?? '' !!}
                                        {{-- Interview to Work in Japan from Grand Asia Force Company Limited  --}}
                                    </p>
                                    <a href="#" class="read-more"
                                        style="font-size:14px;font-weight:bold; color:#062c6d; justify-content:center">Grand
                                        Asia Force Company </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endforeach
            </div>
        </div>
    </section>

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
