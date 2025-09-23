@extends('layouts.main')
@section('content')
     <section class="talk-three-area"
        style="background-color:rgba(182, 202, 235, 0.698);backdrop-filter:blur(10px);">
        <div class="row  d-flex justify-content-center">
            <div class="col-xl-12 col-lg-12">
                <div class="talk-three__form pt-50 pb-50">
                    <div class="section-header mb-50">
                        <h2 >Job Application Form</h2>
                        <span> Submit your CV and apply for a position with us.</span>
                    </div>
                    <form action="{{route('cv.store')}}" method="post" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-lg-4 mb-4">
                                <label for="">
                                    Name *
                                </label>
                                <input type="text" placeholder="Name" name="name" value="{{ old('name') }}"
                                    class="form-control rounded-0">

                            </div>

                            <div class="col-lg-4 mb-4">
                                <label for="">
                                    Email *
                                </label>
                                <input type="email" placeholder="Email" name="email" value="{{ old('email') }}"
                                    class="form-control rounded-0">

                            </div>

                            <div class="col-lg-4 mb-4">
                                <label for="">
                                    Phone *
                                </label>
                                <input type="number" placeholder="Phone" name="phone" value="{{ old('phone') }}"
                                    class="form-control rounded-0">

                            </div>
                            <div class="col-lg-4 mb-4">
                                <label for="">
                                        Applied Position *
                                    </label>
                                    <input type="text" placeholder="Applied Position *" name="position"
                                        value="{{ old('position') }}" class="form-control rounded-0">
                            </div>
                            <div class="col-lg-4 mb-4">
                                <label for="">
                                        Applicant's CV
                                    </label>
                                    <input type="file" placeholder="Applicant's CV *" name="attachment_file"
                                        class="form-control rounded-0">
                            </div>
                            <div class="col-12">
                                <label for="">
                                        Message
                                    </label>
                                    <textarea class="form-control rounded-0" cols="30" rows="5" placeholder="Message"
                                        name="message" value="{{ old('message') }}"></textarea>
                            </div>
                        </div>
                        
                        <button class="theme-btn btn-style-one mt-30">Submit Now <i
                                class="ml-10 fa-light fa-arrow-up-right"></i></button>
                    </form>
                    
                </div>
            </div>

        </div>
    </section>
@endsection