<footer class="footer text-white text-center text-md-start">
    <div class="container">
        <div class="row">
            <!-- Logo and Description -->
             {{-- <div class="col-lg-4 col-md-12 footer-logo">
                @if (isset($all_view['setting']->logo))
                    <a href="{{ route('site.index') }}">
                        <img src="{{ asset($all_view['setting']->logo) }}" alt="Logo">
                    </a>
                @endif
                <div class="footer-description">
                    <p>
                        @if (isset($all_view['common']->footer_first_description))
                            {!! $all_view['common']->footer_first_description !!}
                        @endif
                    </p>
                </div>
            </div>  --}}

            @php
                $currentLocale = app()->getLocale();
            @endphp

            <!-- Dynamic Services based on Locale -->
            @if($currentLocale == 'en')
                <!-- Show First and Third Footer for English -->
                <div class="col-lg-4 col-md-6 footer-services">
                    @if (isset($all_view['common']->footer_first_title))
                        <h5>{{ $all_view['common']->footer_first_title }}</h5>
                    @endif
                  
                    <p>
                        @if (isset($all_view['common']->footer_first_description))
                            {!! $all_view['common']->footer_first_description !!}
                        @endif 
                    </p>
                </div> 
                
                <div class="col-lg-4 col-md-6 footer-services">
                    @if (isset($all_view['common']->footer_third_title))
                        <h5>{{ $all_view['common']->footer_third_title }}</h5>
                    @endif
                  
                    <p>
                        @if (isset($all_view['common']->footer_third_description))
                            {!! $all_view['common']->footer_third_description !!}
                        @endif 
                    </p>
                </div>
            @elseif($currentLocale == 'np')
                <!-- Show Second and Fourth Footer for Nepali -->
                <div class="col-lg-4 col-md-6 footer-services">
                    @if (isset($all_view['common']->footer_second_title))
                        <h5>{{ $all_view['common']->footer_second_title }}</h5>
                    @endif
                  
                    <p>
                        @if (isset($all_view['common']->footer_second_description))
                            {!! $all_view['common']->footer_second_description !!}
                        @endif 
                    </p>
                </div> 
                
                <div class="col-lg-4 col-md-6 footer-services">
                    @if (isset($all_view['common']->footer_fourth_title))
                        <h5>{{ $all_view['common']->footer_fourth_title }}</h5>
                    @endif
                  
                    <p>
                        @if (isset($all_view['common']->footer_fourth_description))
                            {!! $all_view['common']->footer_fourth_description !!}
                        @endif 
                    </p>
                </div>
            @endif

            <!-- Contact Info - This section remains the same as it's common for all locales -->
            <div class="col-lg-4 col-md-6 footer-contact">
                <div>
                    @if (isset($all_view['common']->footer_third_title))
                        <h5>{{ $all_view['common']->footer_third_title }}</h5>
                    @endif
                    <div class="d-flex">
                        <span class="fotter-icon-main px-2">
                            <a href="">
                                <i class="bi bi-envelope-at-fill"></i>
                            </a>
                        </span>
                        <p class="px-2">Email: @if (isset($all_view['setting']->site_email))
                                <a href="mailto:{{ $all_view['setting']->site_email }}">{{ $all_view['setting']->site_email }}</a>
                            @endif
                        </p>
                    </div>
                    <div class="d-flex">
                        <span class="fotter-icon-main">
                            <a href="">
                                <i class="bi bi-phone-fill"></i>
                            </a>
                        </span>
                        {{-- <p class="px-2">Mobile: @if (isset($all_view['setting']->site_mobile))
                                <a href="tel:{{ $all_view['setting']->site_mobile }}">{{ $all_view['setting']->site_mobile }}</a>
                            @endif
                        </p> --}}
                        <p class="px-2">
                        @php
                            $currentLocale = app()->getLocale();
                        @endphp

                        @if($currentLocale == 'en')
                            Phone Number: 
                            @if (isset($all_view['setting']->site_phone))
                                <a href="tel:{{ $all_view['setting']->site_phone }}">{{ $all_view['setting']->site_phone }}</a>
                            @endif
                        @elseif($currentLocale == 'np')
                            मोबाइल: 
                            @if (isset($all_view['setting']->site_mobile))
                                <a href="tel:{{ $all_view['setting']->site_mobile }}">{{ $all_view['setting']->site_mobile }}</a>
                            @endif
                        @endif
                    </p>
                    </div>
                    <div class="d-flex">
                        <span class="fotter-icon-main px-2">
                            <a href="">
                                <i class="bi bi-geo-alt-fill"></i>
                            </a>
                        </span>
                        <p class="px-2">Address: <a href="https://maps.app.goo.gl/FpsBLr424GwRdWAP9">
                                {{-- @if (isset($all_view['setting']->site_first_address))
                                    {{ $all_view['setting']->site_first_address }}
                                @endif
                                @if (isset($all_view['setting']->site_second_address))
                                    {{ $all_view['setting']->site_second_address }}
                                @endif --}}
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
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="social-icons justify-content-center text-center">
            <a class="footer-icon-main-a" href="{{ $all_view['setting']->social_profile_fb }}"><i class="bi bi-facebook"></i></a>
            <a class="footer-icon-main-a" href="{{ $all_view['setting']->social_profile_insta }}"><i class="bi bi-instagram"></i></a>
            <a class="footer-icon-main-a" href="{{ $all_view['setting']->social_profile_tiktok }}"><i class="bi bi-tiktok"></i></a>
            <a class="footer-icon-main-a" href="{{ $all_view['setting']->social_profile_youtube }}"><i class="bi bi-youtube"></i></a>
            <a class="footer-icon-main-a" href="{{ $all_view['setting']->social_profile_whatsapp }}"><i class="bi bi-whatsapp"></i></a>
        </div>
        
        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <p>Copyright &copy; {{ date('Y') }}, @if (isset($all_view['setting']->site_name))
                    {{ $all_view['setting']->site_name }}
                @endif, All right Reserved</p>
        </div>
    </div>
</footer>