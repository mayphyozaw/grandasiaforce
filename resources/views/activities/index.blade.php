@extends('layouts.main')
@section('content')
    <section class="page-title" style="background-image: url({{asset('data/banner/1.jpeg')}});">
		<div class="auto-container">
			<div class="title-outer text-center">
				<h1 class="title">Activities</h1>
				<ul class="page-breadcrumb">
					<li><a href="{{route('welcome')}}">Home</a></li>
					<li>Activities</li>
				</ul>
			</div>
		</div>
	</section>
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
@endsection