@extends('site.layouts.app')
@section('css')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        .contact-card {
            transition: background-color 0.3s, color 0.3s;
            padding: 20px;
            text-align: center;
            border-radius: 5px;
            color: white;
            height: 190px;
        }

        .bg-dark-box {
            background-color: #000000;
        }

        .bg-dark-box:hover {
            background-color: #ff0000;
            color: white;
        }

        .bg-red {
            background-color: #ff0000;
        }

        .bg-red:hover {
            background-color: #343a40;
            color: white;
        }

        .contact-icon {
            font-size: 2rem;
            margin-bottom: 10px;
        }

        /* styles.css */
        .contact-container-card-image {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            color: #fff;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: auto;
        }

        .contact-container {
            display: flex;
            max-width: 900px;
            background-color: #222;
            padding: 20px;
            border-radius: 10px;
        }

        .form-container {
            flex: 1;
            margin-right: 20px;
        }

        .form-container h2 {
            margin-bottom: 20px;
            color: #000;
        }

        .form-container label {
            display: block;
            margin: 10px 0 5px;
            color: #000;
        }

        .form-container input,
        .form-container textarea {
               width: 100%;
    padding: 10px;
    margin-bottom: 10px;
    border: 1px solid #065494;
    border-radius: 5px;
    background-color: #ffffff;
    color: #000;
        }

        .form-container button {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            background-color: #ff5722;
            color: #000;
            cursor: pointer;
        }



        .map-container iframe {
            width: 100%;
            height: 100%;
            border-radius: 10px;
            border: none;
        }

        .CONTACT-US-box {
            background: linear-gradient(to bottom, rgba(33, 83, 223, 0.8), rgba(0, 0, 0, 0.8)), url(./image/LED-Screen-6.webp) no-repeat center center;
            background-size: cover;
            position: relative;
            height: 300px;
        }

        .box-shadow-glass {

            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            box-shadow: 0 5px 24px 9px rgba(255, 255, 255, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 12px;
            padding: 20px;
        }
    </style>
@endsection

@section('content')
    <section class="CONTACT-US-box"
        style="background: linear-gradient(to bottom, rgba(33, 83, 223, 0), rgba(0, 0, 0, 0)), url({{ asset('assets/site/image/LED-Screen-6.PNG') }}) no-repeat center center; background-size: cover;position: relative;height: 300px;">
        <div class="container">
            <div class="text-white py-3">
                {{-- <p class="py-4">CONTACT US</p> --}}
                <h1 class="pt-lg-5 pt-3">CONTACT US </h1>
                <p class="lead">For inquiries, please contact us below</p>
            </div>
        </div>
    </section>


    <section style="background-color: #fff;">
        <div class="container py-5">
            <div class="row text-center">

                <div class="col-md-4 mb-4">
                    <div class="contact-card  box-shadow-glass bg-dark-box">
                        <div class="contact-icon">
                            <a href="">
                                <i class="bi bi-map"></i>
                            </a>
                        </div>
                        <h5>Office Location</h5>
                        <p>
                            
                              @if (isset($all_view['setting']))
                                     @php
                                        $currentLocale = app()->getLocale();
                                    @endphp

                                    @if($currentLocale == 'en')
                                        
                                        {{ $all_view['setting']->site_first_address }}
                                    @elseif($currentLocale == 'np')
                                    
                                        {{ $all_view['setting']->site_second_address }}
                                    @endif
                                @endif
                        </p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="contact-card  box-shadow-glass bg-red">
                        <div class="contact-icon">
                            <a href="">
                                <i class="bi bi-envelope-at-fill"></i>
                            </a>
                        </div>
                        <h5>Email Address</h5>
                        <p style="margin-left: -10px;font-size: 13px;text-align:center">
                            {{ $all_view['setting']->site_email }}</p>
                    </div>
                </div>
             
                <div class="col-md-4 mb-4">
                    <div class="contact-card  box-shadow-glass bg-primary">
                        <div class="contact-icon">
                            <a href="">
                                <i class="bi bi-phone-fill text-white"></i>
                            </a>
                        </div>
                        <h5>Phone Numbers</h5>
                        <p>
                           
                               @php
                            $currentLocale = app()->getLocale();
                        @endphp

                        @if($currentLocale == 'en')
                            
                            @if (isset($all_view['setting']->site_phone))
                                <a class="text-white text-decoration-none" href="tel:{{ $all_view['setting']->site_phone }}">{{ $all_view['setting']->site_phone }}</a>
                            @endif
                        @elseif($currentLocale == 'np')
                          
                            @if (isset($all_view['setting']->site_mobile))
                                <a class="text-white text-decoration-none" href="tel:{{ $all_view['setting']->site_mobile }}">{{ $all_view['setting']->site_mobile }}</a>
                            @endif
                        @endif
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <section class="contact-container-card-image">
        <div class="contact- container py-5">
            <div class="row">
                <div class="col-lg-6 col-md-6 col-sm-12 py-2 form-container">
                    <h2>Feel Free to Contact Us back</h2>
                 

                    <form action="{{ route('contactus.store') }}" method="POST">
                        @csrf
                        <label for="name">Full Name <span>*</span></label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required
                            class="form-control">
                        @error('name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                        <label for="email">Email Address <span>*</span></label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required
                            class="form-control">
                        @error('email')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                        <label for="phone">Phone Number <span>*</span></label>
                        <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" required
                            class="form-control">
                        @error('phone')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                        <label for="subject">Subject</label>
                        <input type="text" id="subject" name="subject" value="{{ old('subject') }}"
                            class="form-control">
                        @error('subject')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                        <label for="message">Comment or Message</label>
                        <textarea id="message" name="message" class="form-control">{{ old('message') }}</textarea>
                        @error('message')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror


                        <button type="submit" class="btn btn-primary mt-3">Send Message</button>
                    </form>
                </div>
                <div class="map-container col-lg-6 col-md-6 col-sm-12">
                    @if ($all_view['setting']->map)
                        {!! $all_view['setting']->map !!}
                    @else
                        <p>
                            Map Not Foun's !
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // Success Message Popup
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: "{{ session('success') }}",
                showConfirmButton: false,
                timer: 3000
            });
        @endif

        // Error Messages Popup
        @if($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                html: `
                    <ul style="text-align:left;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                `,
                showConfirmButton: true
            });
        @endif
    </script>
@endsection
