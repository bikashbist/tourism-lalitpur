@extends('site.layouts.app')
@section('title', 'about')
@section('css')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

   
@endsection
@section('content')
    <section class="background-about-us"
        style="background: url({{ asset($data['featured_pages'][4]->thumbs) }}) no-repeat center center;background-size: cover; background-position: center;background-repeat: no-repeat;position: relative; z-index: 999;">
        <div class="container">
            <div class="text-start">
                @if (isset($data['featured_pages'][4]))
                    <h2>{{ $data['featured_pages'][4]->title }}</h2>
                @endif
            </div>
            <div class="text-start">
                @if (isset($data['featured_pages'][4]))
                    <p class="Installation-text">{!! $data['featured_pages'][4]->short_description !!}</p>
                @endif

            </div>

        </div>
    </section>
    <section class="about-namastey bg-white py-lg-5 py-3">
        <div class="container">
            @php
                $aboutCeos = App\Models\AboutCeo::all();
            @endphp

            @foreach ($aboutCeos as $aboutCeo)
                <div class="row g-lg-5 g-3">
                    <div class="col-md-6 col-lg-6">

                        <div class="about-text-namastey ">
                            <h2>
                                {{ $aboutCeo->title }}
                            </h2>

                            <p>{!! $aboutCeo->short_description !!}</p>

                        </div>
                    </div>
                    <div class="col-md-6 col-lg-6 d-flex align-items-center">
                        <div class="about-ceo">
                            <img src="{{ asset($aboutCeo->image) }}" alt="{{ $aboutCeo->title }}" />
                        </div>

                    </div>

                </div>
            @endforeach
        </div>
    </section>
 
     <section class="meet-our-team bg-light py-5">
        <div class="container">
            <div class="text-center mb-lg-4 mb-3">
                <h2>Meet Our Team</h2>
            </div>

            <div class="row justify-content-center">
                @php
                    $teams = App\Models\OurTeam::where('status', 1)->orderBy('display_order')->get();
                @endphp

                @foreach ($teams as $team)
                    <div class="col-md-6 col-lg-3 mb-4">
                        <div class="team-member text-center">
                            <div class="team-img-container">
                                <img src="{{ asset($team->image) }}" alt="{{ $team->title }}"
                                    class="team-img rounded-circle">
                            </div>
                            <div class="team-info mt-3">
                                <h5 class="member-name">{{ $team->title }}</h5>
                                <p class="member-position">{{ $team->designation ?? 'Team Member' }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section> 



  
    <section class="background-mission-vision">
        <div class="container">
            <div class="text-center mb-5">
                <h2>Our Mission & Vision</h2>
            </div>
            <div class="row">
                @php
                    $missions = App\Models\Mission::all();
                @endphp

                @foreach ($missions as $mission)
                    <div class="col-md-6 col-lg-3 py-2">
                        <div class="card card-custom">
                            <div class="card-header-a overflow-hidden">
                                @if ($mission->imagth)
                                    <img width="40" height="40" class="rounded-circle" src="{{ asset($mission->imagth) }}" alt="{{ $mission->title }}"
                                        class="mission-icon">
                                @else
                                    <i class="bi bi-trophy"></i>
                                @endif
                            </div>
                            <div class="card-body">
                                <h5 class="card-title">{{ $mission->title }}</h5>
                                <div class="card-text">{!! $mission->short_description !!}</div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    {{-- <div class="services-section-abc" style="background-color:#1f1f1f;">
    <div class="container text-center py-5">
        <h2 class="mb-5 text-white">Our Services</h2>
        <div class="row">
            <div class="col-md-6 col-lg-3">
                <div class="service-card">
                    <a href="{{route('site.rentals')}}#section1">
                        <div class="rental-box">
                            <img src="{{ asset('assets/site/image/1.png')}}" class="img-fluid" alt="Sounds" />
                            <h4>Sound Rental</h4>
                        </div>
                    </a>
                    <p class="card-text-a">
                        Experience crystal-clear audio with our top-tier sound systems.
                        Whether it's a small gathering or a large-scale event, our sound
                        solutions ensure perfect acoustics and an immersive auditory
                        experience.
                    </p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="service-card">
                    <a href="{{route('site.rentals')}}#section2">
                        <div class="rental-box">
                            <img src="{{ asset('assets/site/image/2.png')}}" class="img-fluid" alt="Lights" />
                            <h4>Lighting Rental</h4>
                        </div>
                    </a>
                    <p class="card-text-a">
                        Transform your event with our dynamic lighting solutions. From
                        subtle ambient lighting to vibrant stage effects, our lighting
                        services create the perfect atmosphere for any occasion.
                    </p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="service-card">
                    <div class="rental-box">
                        <a href="{{route('site.rentals')}}#section3" class="rental-text-none">
                            <img
                                src="{{ asset('assets/site/image/3.png')}}"
                                class="img-fluid"
                                alt="LED Video Wall" />
                            <h4>LED Video Wall</h4>
                        </a>
                    </div>
                    <p class="card-text-a">
                        Enhance your presentations and visual displays with our
                        high-definition screens. Ideal for seminars, conferences, and
                        live events, our screens ensure every detail is seen with
                        clarity and precision.
                    </p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="service-card">
                    <div class="rental-box">
                        <a href="{{route('site.rentals')}}#section4" class="rental-text-none">
                            <img src="{{ asset('assets/site/image/4.png')}}" class="img-fluid" alt="Stage" />
                            <h4>Stage Rental</h4>
                        </a>
                    </div>

                    <p class="card-text-a">
                        Create a focal point for your event with our customizable
                        stages. Our stages are designed to be sturdy, safe, and
                        versatile, catering to events of all sizes and styles.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div> --}}
    <div class="services-section-abc" style="background-color:#1f1f1f;">
        <div class="container text-center py-5">
            <h2 class="mb-5 text-white">Event Production Services</h2>
            <div class="row">
                @php
                    $categories = \App\Models\RentalCategory::where('status', 1)->orderBy('order')->get();
                @endphp

                @foreach ($categories as $index => $category)
                    <div class="col-md-6 col-lg-3">
                        <div class="service-card">
                            <a href="{{ route('site.rentals') }}#section{{ $index + 1 }}">
                                <div class="rental-box">
                                    <img src="{{ asset($category->thumbs) }}" class="img-fluid"
                                        alt="{{ $category->title }}" />
                                    <h4>{{ $category->title }} </h4>
                                </div>
                            </a>
                            <p class="card-text-a">
                                @php
                                    $words = str_word_count($category->description, 1);
                                    $limited = implode(' ', array_slice($words, 0, 20));
                                    echo $limited;
                                    if (count($words) > 20) {
                                        echo ' ... <br> <a href="' .
                                            route('site.rentals') .
                                            '#section' .
                                            ($index + 1) .
                                            '" class="read-more"> Read More</a>';
                                    }
                                @endphp
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <section class="blog-section-abc">
        <div class="container py-4">
            <h2 class="mb-5 text-white text-center">Our Certificates</h2>
            <div class="row g-lg-5 g-3">
                @forelse(App\Models\Certificate::latest()->get() as $certificate)
                    <div class="col-md-3 blog-card">
                        <a href="{{ route('site.certificate.show', $certificate->id) }}">
                            <div class="blog1">
                                <div class="blog2">
                                    @if ($certificate->image)
                                        <img src="{{ asset($certificate->image) }}" alt="{{ $certificate->title }}" />
                                    @elseif($certificate->imageth)
                                        <img src="{{ asset($certificate->imageth) }}" alt="{{ $certificate->title }}" />
                                    @else
                                        <img src="https://sertifier.com/blog/wp-content/uploads/2020/10/certificate-text-samples.jpg"
                                            alt="Default Certificate" />
                                    @endif
                                </div>
                                <div class="blog-card-body-a">
                                    <a
                                        href="{{ route('site.certificate.show', $certificate->id) }}">{{ $certificate->title }}</a>
                                </div>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-12 text-center text-white">
                        <p>No certificates available yet.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- <section class="py-5 text-center section-background">
        <div class="container">
            <h2 class="mb-5 section-title">Why Choose Namaste Sound?</h2>
            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="Why-Choose">
                        <div class="Why-Choose1">
                            <div class="icon-abc mb-3">
                                <i class="bi bi-trophy"></i>
                            </div>
                            <h3 class="card-title">Expertise</h3>
                            <p class="card-text">
                                Our team of professionals brings years of experience to every
                                project, ensuring flawless execution and a seamless event
                                experience.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="Why-Choose">
                        <div class="Why-Choose1">
                            <div class="icon-abc mb-3">
                                <i class="bi bi-star-fill"></i>
                            </div>
                            <h3 class="card-title">Quality Equipment</h3>
                            <p class="card-text">
                                We invest in the latest technology and high-quality equipment
                                to deliver exceptional performance and reliability.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="Why-Choose">
                        <div class="Why-Choose1">
                            <div class="icon-abc mb-3">
                                <i class="bi bi-trophy"></i>
                            </div>
                            <h3 class="card-title">Nationwide Service</h3>
                            <p class="card-text">
                                From Kathmandu to the far reaches of Nepal, our services are
                                available across the nation, ensuring your event receives the
                                best support wherever it is held.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="Why-Choose">
                        <div class="Why-Choose1">
                            <div class="icon-abc mb-3">
                                <i class="bi bi-star-fill"></i>
                            </div>
                            <h3 class="card-title">Customer Satisfaction</h3>
                            <p class="card-text">
                                Our commitment to excellence means we prioritize your
                                satisfaction, working closely with you to meet and exceed your
                                expectations.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>  --}}
    <section class="py-5 text-center section-background">
    <div class="container">
        <h2 class="mb-5 section-title">Why Choose Namaste Sound?</h2>
        <div class="row">
            @php
                $whyChooses = App\Models\WhyChoose::all();
            @endphp
            
            @foreach($whyChooses as $whyChoose)
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="Why-Choose">
                    <div class="Why-Choose1">
                        <div class="icon-abc">
                            @if($whyChoose->image)
                                <img  width="40" height="40" class="rounded-circle" src="{{ asset($whyChoose->image) }}" alt="{{ $whyChoose->title }}" class="why-choose-icon">
                            @else
                                <i class="bi bi-trophy"></i>
                            @endif
                        </div>
                        <div class="p-3">
                            <h3 class="card-title mb-3">{{ $whyChoose->title }}</h3>
                            <div class="card-text">{!! $whyChoose->short_description !!}</div>
                        </div>
                       
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
    {{-- <section class="py-5 text-center call-to-action-section">
        <div class="container">
            <h2 class="mb-4">Let's Make Your Event Unforgettable</h2>
            <p class="mb-4">
                At Namaste Sound, we understand that every event is unique. Our
                personalized approach ensures that we provide tailored solutions that
                perfectly match your vision and requirements. Whether you’re planning
                a festival, a concert, a corporate event, or a private celebration, we
                are here to help make it unforgettable.
            </p>
            <p class="mb-5">
                Contact us today to learn more about our services and how we can
                assist in making your next event a remarkable success.
            </p>
            <a href="{{ route('site.contact') }}" class="btn btn-danger btn-lg">
                <i class="bi bi-telephone-fill"></i> CONTACT US
            </a>
        </div>
    </section> --}}

    <section class="py-5 text-center call-to-action-section">
    <div class="container">
        @php
            $eventUnforgatables = App\Models\EventUnforgatable::all();
        @endphp
        
        @foreach($eventUnforgatables as $eventUnforgatable)
            <h2 class="mb-4">{{ $eventUnforgatable->title }}</h2>
            <p class="mb-4">
                {!! $eventUnforgatable->short_description !!}
            </p>
        @endforeach
        
        {{-- <p class="mb-5">
            Contact us today to learn more about our services and how we can
            assist in making your next event a remarkable success.
        </p> --}}
        <a href="{{ route('site.contact') }}" class="btn btn-danger btn-lg">
            <i class="bi bi-telephone-fill"></i> CONTACT US
        </a>
    </div>
</section>
@endsection
@section('js')
@endsection
