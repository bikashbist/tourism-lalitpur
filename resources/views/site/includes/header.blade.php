<!-- Top Bar -->
<nav style="background-color: #dc143c;padding:2px 0px;">
    <div class="container">
        <div class="row">
            <div class="col-lg-5 d-flex align-items-center">
                <p class="text-white mb-0 d-none d-md-block">
                    CALL US TODAY :
                    @if (isset($all_view['setting']->site_phone))
                        {{ $all_view['setting']->site_phone }},
                        {{ $all_view['setting']->site_mobile }}
                    @endif
                </p>
                <p class="text-white mb-0 d-block d-md-none">
                    CALL US TODAY :
                    @if (isset($all_view['setting']->site_phone))
                        {{ $all_view['setting']->site_phone }},
                        {{ $all_view['setting']->site_mobile }}
                    @endif
                </p>
            </div>
            <!-- Language Dropdown -->

            <div class="col-lg-7 d-flex justify-content-end align-items-center">
                <div class="d-none d-md-block">
                    <div class="d-flex">
                        <a href="{{ $all_view['setting']->social_profile_fb }}" class="me-2 icon-home"><i
                                class="bi bi-facebook"></i></a>
                        <a href="{{ $all_view['setting']->social_profile_insta }}" class="me-2 icon-home"><i
                                class="bi bi-instagram"></i></a>
                        <a href="{{ $all_view['setting']->social_profile_youtube }}" class="me-2 icon-home"><i
                                class="bi bi-youtube"></i></a>
                        <a href="{{ $all_view['setting']->social_profile_tiktok }}" class="me-2 icon-home"><i
                                class="bi bi-tiktok"></i></a>
                        <a href="{{ $all_view['setting']->social_profile_whatsapp }}" class="icon-home"><i
                                class="bi bi-whatsapp"></i></a>
                    </div>
                </div>

                <!-- Mobile Search Icon -->
                <div class="d-lg-none">
                    <button class="btn btn-link text-white search-toggle-mobile" type="button">
                        <i class="bi bi-search" style="font-size: 1.5rem;"></i>
                    </button>
                </div>
                 <div class="dropdown ms-3">
                    <button class="btn btn-sm btn-outline-light dropdown-toggle" type="button" id="languageDropdown"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        {{ app()->getLocale() == 'np' ? 'नेपाली' : 'English' }}
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="languageDropdown"
                        style="z-index: 1100">
                        <li>
                            <a class="dropdown-item" href="{{ route('change.language', 'en') }}">English</a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('change.language', 'np') }}">नेपाली</a>
                        </li>
                    </ul>
                </div>
            </div>
          
        </div>


    </div>

</nav>
<nav class="middle-top py-2 align-items-center" 
     style="background-image: url('{{ asset('assets/site/background.png') }}');">
    <div class="container">
        <div class="row">
            <div class="col-lg-2">
                @if (isset($all_view['setting']->logo))
                    <a href="{{ route('site.index') }}">
                        <img class="logo-part" src="{{ asset($all_view['setting']->logo) }}" alt="Logo">
                    </a>
                @endif
            </div>

            <div class="col-lg-7 text-center">

                @if (isset($all_view['setting']))
                    @php
                        $currentLocale = app()->getLocale();
                    @endphp

                    @if($currentLocale == 'en')
                        <!-- Show English content -->
                        <h4>{{ $all_view['setting']->site_name }}</h4>
                        <h2>{{ $all_view['setting']->first_title }}</h2>
                        <h5 class="mb-0">{{ $all_view['setting']->site_first_address }}</h5>
                    @elseif($currentLocale == 'np')
                        <!-- Show Nepali content -->
                        <h4>{{ $all_view['setting']->cms_title  }}</h4>
                        <h2>{{ $all_view['setting']->second_title }}</h2>
                        <h5 class="mb-0">{{ $all_view['setting']->site_second_address }}</h5>
                    @endif
                @endif



                {{-- @if (isset($all_view['setting']))
                    
                     
                    <h4> {{ $all_view['setting']->first_title }}</h4>
                    <h2> {{ $all_view['setting']->second_title }}</h2>
                    <h5 class="mb-0">{{ $all_view['setting']->site_first_address }}</h5>
                @endif --}}
            </div>


            <div class="col-lg-3 d-flex align-items-center justify-content-end">
                <!-- Desktop Search (Always Visible) -->
                
               <img height="100" src="{{ asset('assets/site/flag.gif') }}" alt="flag">

            </div>
        </div>
    </div>
</nav>

<nav class="navbar py-0 navbar-expand-lg sticky-top" style="background-color: #065494;">
    <div class="container">
        <!-- Mobile Toggler -->
        <button class="navbar-toggler bg-light" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu"
            aria-controls="mobileMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
       @if (isset($all_view['setting']->logo))
            <a href="{{ route('site.index') }}">
                <img class="logo-part logo-navbar-icon" 
                    src="{{ asset($all_view['setting']->logo) }}" 
                    alt="Logo" 
                    style="object-fit:contain; ">
            </a>
        @endif


        <!-- Desktop Menu -->
        <div class="collapse navbar-collapse d-none d-lg-flex" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                @if (isset($data['menu']) && count($data['menu']) > 0)
                    @foreach ($data['menu'] as $row)
                        <li class="nav-item dropdown">
                            <a class="nav-link text-white {{ isset($row['child']) ? 'dropdown-toggle' : '' }}"
                                href="{{ url($row['url']) }}" 
                                id="navbarDropdown{{ $row['id'] ?? '' }}" 
                                role="button"
                                @if (isset($row['child'])) 
                                    data-bs-toggle="dropdown" 
                                    aria-expanded="false" 
                                @endif
                                @if($row['target'] == '_blank')
                                    target="_blank"
                                @endif>
                                {{ $row['menu_name'] }} {{-- This is already translated --}}
                            </a>
                            
                            @if (isset($row['child']) && count($row['child']) > 0)
                                <ul class="dropdown-menu" aria-labelledby="navbarDropdown{{ $row['id'] ?? '' }}">
                                    @foreach ($row['child'] as $child)
                                        <li>
                                            <a class="dropdown-item" 
                                               href="{{ url($child['url']) }}"
                                               @if($child['target'] == '_blank')
                                                    target="_blank"
                                               @endif>
                                                {{ $child['menu_name'] }} {{-- This is already translated --}}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </li>
                    @endforeach
                @endif
            </ul>

            <!-- Search -->
            {{-- <div class="position-relative ms-3">
                <div class="input-group">
                    <input type="text" class="form-control mobile-search-input" placeholder="Search..."
                        aria-label="Search">
                    <button class="btn btn-light mobile-search-btn" type="button">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
                
                <div class="mobile-search-results bg-white mt-1 rounded shadow"
                    style="max-height: 200px; overflow-y: auto;"></div>
            </div> --}}
           <div class="position-relative ms-3">
            <div class="input-group mobile-search-wrapper">
                <input type="text" class="form-control mobile-search-input" placeholder="Search..." aria-label="Search">
                <button class="btn mobile-search-btn" type="button">
                    <i class="bi bi-search"></i>
                </button>
            </div>
            <div class="mobile-search-results bg-white mt-1 rounded shadow"
                style="max-height: 200px; overflow-y: auto;"></div>
        </div>


        </div>
    </div>
</nav>
<!-- Main Navbar -->
{{-- <nav class="navbar py-0 navbar-expand-lg sticky-top" style="background-color: #065494;">
    <div class="container">


        <!-- Mobile Toggler -->
        <button class="navbar-toggler bg-light" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu"
            aria-controls="mobileMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Desktop Menu -->
        <div class="collapse navbar-collapse d-none d-lg-flex" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                @if (isset($data['menu']))
                    @foreach ($data['menu'] as $row)
                        <li class="nav-item dropdown">
                            <a class="nav-link text-white {{ array_key_exists('child', $row) ? 'dropdown-toggle' : '' }}"
                                href="{{ url($row['url']) }}" id="navbarDropdown{{ $row['id'] ?? '' }}" role="button"
                                @if (array_key_exists('child', $row)) data-bs-toggle="dropdown" aria-expanded="false" @endif>
                                {{ $row['menu_name'] }}
                            </a>
                            @if (array_key_exists('child', $row))
                                <ul class="dropdown-menu" aria-labelledby="navbarDropdown{{ $row['id'] ?? '' }}">
                                    @foreach ($row['child'] as $child)
                                        <li><a class="dropdown-item"
                                                href="{{ url($child['url']) }}">{{ $child['menu_name'] }}</a></li>
                                    @endforeach
                                </ul>
                            @endif
                        </li>
                    @endforeach
                @endif
            </ul>

        
            <div class="position-relative">

                    <div class="input-group">
                        <input type="text" class="form-control mobile-search-input" placeholder="Search..."
                            aria-label="Search">
                        <button class="btn btn-light mobile-search-btn" type="button">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                    <!-- Search Results -->
                    <div class="mobile-search-results bg-white mt-1 rounded shadow"
                        style="max-height: 200px; overflow-y: auto;"></div>

                </div>
        </div>
    </div>
</nav> --}}

<!-- Offcanvas Mobile Menu -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="mobileMenu" aria-labelledby="mobileMenuLabel">
    <div class="offcanvas-header" style="background-color: #000000">
        <h5 class="offcanvas-title" id="mobileMenuLabel">
            @if (isset($all_view['setting']->logo))
                <a href="{{ route('site.index') }}">
                    <img src="{{ asset($all_view['setting']->logo) }}" alt="Logo"
                        style="height: 60px; width: 90px;">
                </a>
            @endif
        </h5>
        <button type="button" class="btn-close text-reset bg-light" data-bs-dismiss="offcanvas"
            aria-label="Close"></button>
    </div>
    <div class="offcanvas-body" style="background:#2b2b2b;">
        <ul class="navbar-nav mb-3">
            @if (isset($data['menu']))
                @foreach ($data['menu'] as $row)
                    <li class="nav-item">
                        <a class="nav-link text-white {{ array_key_exists('child', $row) ? 'dropdown-toggle' : '' }}"
                            href="{{ url($row['url']) }}"
                            @if (array_key_exists('child', $row)) data-bs-toggle="collapse" data-bs-target="#submenu{{ $row['id'] ?? '' }}" @endif
                            style="border-bottom: 2px solid #797979;">
                            {{ $row['menu_name'] }}
                        </a>

                        @if (array_key_exists('child', $row))
                            <ul class="collapse list-unstyled ps-3" id="submenu{{ $row['id'] ?? '' }}">
                                @foreach ($row['child'] as $child)
                                    <li><a class="nav-link text-white"
                                            href="{{ url($child['url']) }}">{{ $child['menu_name'] }}</a></li>
                                @endforeach
                            </ul>
                        @endif
                    </li>
                @endforeach
            @endif
        </ul>

        <!-- Mobile Search -->
        <div class="mb-3">
            <div class="input-group">
                <input type="text" class="form-control mobile-search-input" placeholder="Search..."
                    aria-label="Search">
                <button class="btn btn-light mobile-search-btn" type="button">
                    <i class="bi bi-search"></i>
                </button>
            </div>
            <!-- Mobile Search Results -->
            <div class="mobile-search-results bg-white mt-1 rounded shadow"
                style="display: none; max-height: 200px; overflow-y: auto;"></div>
        </div>

        <!-- Mobile Social Icons -->
        <div class="d-flex">
            <a href="{{ $all_view['setting']->social_profile_fb }}" class="me-2 icon-home"><i
                    class="bi bi-facebook"></i></a>
            <a href="{{ $all_view['setting']->social_profile_insta }}" class="me-2 icon-home"><i
                    class="bi bi-instagram"></i></a>
            <a href="{{ $all_view['setting']->social_profile_youtube }}" class="me-2 icon-home"><i
                    class="bi bi-youtube"></i></a>
            <a href="{{ $all_view['setting']->social_profile_tiktok }}" class="me-2 icon-home"><i
                    class="bi bi-tiktok"></i></a>
            <a href="{{ $all_view['setting']->social_profile_whatsapp }}" class="icon-home"><i
                    class="bi bi-whatsapp"></i></a>
        </div>
    </div>
</div>

<style>
    .search-results a,
    .mobile-search-results a {
        display: block;
        padding: 10px 15px;
        color: #333;
        text-decoration: none;
        border-bottom: 1px solid #eee;
    }

    .search-results a:last-child,
    .mobile-search-results a:last-child {
        border-bottom: none;
    }

    .search-results a:hover,
    .mobile-search-results a:hover {
        background-color: #f8f9fa;
    }

    .search-container {
        transition: all 0.3s ease;

    }

    /* Show dropdown on hover only for desktop */
    @media (min-width: 992px) {
        .navbar .dropdown:hover>.dropdown-menu {
            display: block;
        }

        .search-container {
            transition: all 0.3s ease;
            display: block;
            z-index: 1000;
            width: 800px;
            background: rgb(31 31 31);
            padding: 20px 20px;
            border-radius: 10px;
            display: none;
        }
    }
</style>

<!-- Your existing HTML code remains the same until the script section -->


<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Elements
        const searchToggleDesktop = document.querySelector('.search-toggle-desktop');
        const searchToggleMobile = document.querySelector('.search-toggle-mobile');
        const searchContainer = document.querySelector('.search-container');
        const searchInput = document.querySelector('.search-input');
        const searchBtn = document.querySelector('.search-btn');
        const closeSearch = document.querySelector('.close-search');
        const searchResults = document.querySelector('.search-results');

        const mobileSearchInput = document.querySelector('.mobile-search-input');
        const mobileSearchBtn = document.querySelector('.mobile-search-btn');
        const mobileSearchResults = document.querySelector('.mobile-search-results');

        // Toggle search input visibility for desktop
        if (searchToggleDesktop) {
            searchToggleDesktop.addEventListener('click', function() {
                const isVisible = searchContainer.style.display === 'block';
                searchContainer.style.display = isVisible ? 'none' : 'block';
                if (!isVisible) {
                    searchInput.focus();
                }
            });
        }

        // Toggle search input visibility for mobile
        if (searchToggleMobile) {
            searchToggleMobile.addEventListener('click', function() {
                // Mobile search is already visible in the offcanvas, just focus on it
                if (mobileSearchInput) {
                    mobileSearchInput.focus();
                }
            });
        }

        // Close search
        if (closeSearch) {
            closeSearch.addEventListener('click', function() {
                searchContainer.style.display = 'none';
                if (searchResults) searchResults.style.display = 'none';
                if (searchInput) searchInput.value = '';
            });
        }

        // Perform search on button click
        if (searchBtn) {
            searchBtn.addEventListener('click', function() {
                performSearch(searchInput.value, searchResults);
            });
        }

        if (mobileSearchBtn) {
            mobileSearchBtn.addEventListener('click', function() {
                performSearch(mobileSearchInput.value, mobileSearchResults);
            });
        }

        // Perform search on Enter key
        if (searchInput) {
            searchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    performSearch(searchInput.value, searchResults);
                }
            });
        }

        if (mobileSearchInput) {
            mobileSearchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    performSearch(mobileSearchInput.value, mobileSearchResults);
                }
            });
        }

        // Real-time search as user types
        let searchTimeout;
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                const query = this.value.trim();

                if (query.length < 2) {
                    if (searchResults) searchResults.style.display = 'none';
                    return;
                }

                searchTimeout = setTimeout(() => {
                    performSearch(query, searchResults, true);
                }, 300);
            });
        }

        if (mobileSearchInput) {
            mobileSearchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                const query = this.value.trim();

                if (query.length < 2) {
                    if (mobileSearchResults) mobileSearchResults.style.display = 'none';
                    return;
                }

                searchTimeout = setTimeout(() => {
                    performSearch(query, mobileSearchResults, true);
                }, 300);
            });
        }

        // Close search when clicking outside (for desktop)
        document.addEventListener('click', function(e) {
            if (searchContainer && !searchContainer.contains(e.target) && searchToggleDesktop && !
                searchToggleDesktop.contains(e.target)) {
                searchContainer.style.display = 'none';
                if (searchResults) searchResults.style.display = 'none';
            }
        });

        // Function to perform search
        // Function to perform search
        function performSearch(query, resultsContainer, isRealTime = false) {
            if (!query || !resultsContainer) {
                if (resultsContainer) resultsContainer.style.display = 'none';
                return;
            }

            // Show loading state
            resultsContainer.innerHTML = '<div class="p-3 text-center">Searching...</div>';
            resultsContainer.style.display = 'block';

            // Make AJAX request to your search endpoint
            fetch(`/search?search=${encodeURIComponent(query)}&ajax=1`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    if (data && data.length > 0) {
                        resultsContainer.innerHTML = '';
                        data.forEach(item => {
                            // Check if post_unique_id exists before creating link
                            if (item.post_unique_id) {
                                const resultItem = document.createElement('a');
                                resultItem.href = `/post/${item.post_unique_id}`;
                                resultItem.innerHTML = `<div class="fw-bold">${item.title}</div>`;
                                resultItem.classList.add('dropdown-item');
                                resultsContainer.appendChild(resultItem);
                            }
                        });

                        // If no valid results after filtering
                        if (resultsContainer.children.length === 0) {
                            resultsContainer.innerHTML =
                                '<div class="p-3 text-center">No results found</div>';
                        }
                    } else {
                        resultsContainer.innerHTML = '<div class="p-3 text-center">No results found</div>';
                    }
                })
                .catch(error => {
                    console.error('Search error:', error);
                    resultsContainer.innerHTML =
                        '<div class="p-3 text-center">Error performing search</div>';
                });
        }
    });
    
</script>
