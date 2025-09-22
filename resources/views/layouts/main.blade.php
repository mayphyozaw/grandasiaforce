<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="utf-8">
<title>Grand Asia Force Co.,Ltd</title>

<link href="{{asset('assets/css/bootstrap.min.css')}}" rel="stylesheet">
<link href="{{asset('assets/css/swiper-bundle.min.css')}}" rel="stylesheet">
<link href="{{asset('assets/css/style.css')}}" rel="stylesheet">

<link rel="shortcut icon" href="{{asset('assets/images/favicon.png')}}" type="image/x-icon">
<link rel="icon" href="{{asset('assets/images/favicon.png')}}" type="image/x-icon">

<!-- Responsive -->
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
<script src="{{asset('assets/js/html5shiv.js')}}"></script>
<script src="{{asset('assets/js/respond.js')}}"></script>
</head>

<body>
<div class="page-wrapper">

	
	
	@include('layouts.header')
	@if (URL::current() == route('welcome'))
            @include('layouts.slider')
    @endif
	
	@yield('content')
	
	@include('layouts.footer')

</div>

<div class="scroll-to-top scroll-to-target" data-target="html"><span class="fa fa-angle-up"></span></div>

<script data-cfasync="false" src="../../cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js">
</script><script src="{{asset('assets/js/jquery.js')}}"></script>
<script src="{{asset('assets/js/popper.min.js')}}"></script>
<script src="{{asset('assets/js/bootstrap.min.js')}}"></script>
<script src="{{asset('assets/js/swiper-bundle.min.js')}}"></script>
<script src="{{asset('assets/js/jquery.fancybox.js')}}"></script>
<script src="{{asset('assets/js/wow.js')}}"></script>
<script src="{{asset('assets/js/appear.js')}}"></script>
<script src="{{asset('assets/js/gsap.min.js')}}"></script>
<script src="{{asset('assets/js/ScrollTrigger.min.js')}}"></script>
<script src="{{asset('assets/js/SplitText.min.js')}}"></script>
<script src="{{asset('assets/js/splitType.js')}}"></script>
<script src="{{asset('assets/js/select2.min.js')}}"></script>
<script src="{{asset('assets/js/owl.js')}}"></script>
<script src="{{asset('assets/js/script.js')}}"></script>
<script src="{{asset('assets/js/script-gsap.js')}}"></script>
</body>

</html>