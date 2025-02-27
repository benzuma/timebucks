<header
    class="Header dsm Container Container--fluid js-navHeader  bg-gradient-to-r from-[#202020] via-[#696778] to-[#3329a8] text-white">
    <div class="Header-gridWrapper js-navAnimateElement  bg-gradient-to-r  from-[#202020] via-[#696778] to-[#3329a8]">
        <div class="Header-logoSection">
            <a class="Header-logo" href="{{ route('home') }}" data-track-nav-click="{{ config('app.name') }}Home Link">
                <svg width='100' height='1px'>
                </svg>
                <img src="{{ asset('logo.png') }}" width='100px' height='19' alt="">
            </a>
        </div>
        <div class="Header-mediaTypesSection js-navAnimateElement">
            <nav class="Header-navWrapper" aria-label="Main media navigation">
                <ul class="MediaNav">
                    <li class="MediaNav-item" data-track-nav-hover="Footage Dropdown" data-qa="nav-item-hover-footage">
                        <a href=" {{ route('home') }}" class="MediaNav-link" data-qa="nav-link-footage"
                            data-track-nav-click="Footage Link">
                            Home </a>
                        <ul class="MediaNav-submenu">
                            <li class="MediaNav-item MediaNav-item--small">
                                <a href=" {{ route('dashboard') }}" class="MediaNav-link" data-qa="nav-link-creative"
                                    data-track-nav-click="Commercial Footage Link">
                                    Dashboard </a>
                            </li>

                            <li class="MediaNav-item MediaNav-item--small">
                                <a href=" {{ route('support.ticket.user.view') }}" class="MediaNav-link"
                                    data-qa="nav-link-creative" data-track-nav-click="Commercial Footage Link">Support
                                </a>
                            </li>
                            <li class="MediaNav-item MediaNav-item--small">
                                <a href="{{ route('transactions') }}" class="MediaNav-link"
                                    data-qa="nav-link-news-archival" data-track-nav-click="News & Archival Link">
                                    Transactions </a>
                            </li>

                            <li class="MediaNav-item MediaNav-item--small">
                                <a href="{{ route('team') }}" class="MediaNav-link" data-qa="nav-link-news-archival"
                                    data-track-nav-click="News & Archival Link">
                                    Friends</a>
                            </li>

                            <li class="MediaNav-item MediaNav-item--small">
                                <a href="{{ route('withdraw') }}" class="MediaNav-link" data-qa="nav-link-news-archival"
                                    data-track-nav-click="News & Archival Link">
                                    Withdraw</a>
                            </li>


                            <li class="MediaNav-item MediaNav-item--small">
                                <a href="{{ route('all-postpaid-marketers') }}" class="MediaNav-link"
                                    data-qa="nav-link-news-archival" data-track-nav-click="News & Archival Link">
                                    Postpaid marketers</a>
                            </li>


                            <li class="MediaNav-item MediaNav-item--small">
                                <a href="{{ route('credit-card-withdrawal') }}" class="MediaNav-link"
                                    data-qa="nav-link-news-archival" data-track-nav-click="News & Archival Link">
                                    Apply Credit Card Withdrawal</a>
                            </li>

                            <li class="MediaNav-item MediaNav-item--small">
                                <a href="{{ route('home') }}" class="MediaNav-link" data-qa="nav-link-news-archival"
                                    data-track-nav-click="News & Archival Link">
                                    Watch Videos</a>
                            </li>

                            <li class="MediaNav-item MediaNav-item--small">
                                <a href="{{ route('sponsored-referrals') }}" class="MediaNav-link"
                                    data-qa="nav-link-news-archival" data-track-nav-click="News & Archival Link">
                                    Hire a marketer</a>
                            </li>
                            @auth

                                <li class="MediaNav-item MediaNav-item--small hidden md:block">
                                    <a href="{{ route('logout') }}" class="MediaNav-link  hidden md:block"
                                        data-qa="nav-link-news-archival" data-track-nav-click="News & Archival Link">
                                        Logout</a>
                                </li>
                            @endauth


                            @guest

                                <li class="MediaNav-item MediaNav-item--small hidden md:block">
                                    <a href="{{ route('login') }}" class="MediaNav-link  hidden md:block"
                                        data-qa="nav-link-news-archival" data-track-nav-click="News & Archival Link">
                                        Login</a>
                                </li>


                                <li class="MediaNav-item MediaNav-item--small hidden md:block">
                                    <a href="{{ route('register') }}" class="MediaNav-link  hidden md:block"
                                        data-qa="nav-link-news-archival" data-track-nav-click="News & Archival Link">
                                        Regiter</a>
                                </li>
                            @endguest

                        </ul>
                    </li>
                    {{-- <li class="MediaNav-item">
                        <a href="https://www.pond5.com/royalty-free-music/" class="MediaNav-link"
                            data-qa="nav-link-music" data-track-nav-click="Music Link">
                            <span aria-hidden="true">Music<span>
                                    <span class="u-isHiddenVisually">Music Home</span>
                        </a>
                    </li>
                    <li class="MediaNav-item">
                        <a href="https://www.pond5.com/sound-effects/" class="MediaNav-link" data-qa="nav-link-sfx"
                            data-track-nav-click="SFX Link">
                            Sound Effects <span class="u-isHiddenVisually">Sound Effects Home</span>
                        </a>
                    </li> --}}
                    {{-- <li class="MediaNav-item MediaNav-item--more" data-track-nav-hover="More Dropdown"
                        data-qa="nav-item-hover-more">
                        <button class="MediaNav-button js-toggleMoreMobile" role="button" data-qa="nav-link-more"
                            data-track-nav-click="More Button">
                            <span aria-hidden="true">More</span>
                            <span class="u-isHiddenVisually">Show more media types</span>
                            <i class="MediaNav-chevron icon-right"></i>
                        </button>
                        <ul class="MediaNav-submenu MediaNav-submenu--more">
                            <li class="MediaNav-item">
                                <a href="https://www.pond5.com/after-effects/" class="MediaNav-link"
                                    data-qa="nav-link-after-effects" data-track-nav-click="After Effects Link">
                                    <span aria-hidden="true">After Effects</span>
                                    <span class="u-isHiddenVisually">After Effects Home</span>
                                </a>
                            </li>
                            <li class="MediaNav-item">
                                <a href="https://www.pond5.com/stock-images/?media=photos" class="MediaNav-link"
                                    data-qa="nav-link-photos" data-track-nav-click="Photos Link">
                                    <span aria-hidden="true">Photos</span>
                                    <span class="u-isHiddenVisually">Photos Home</span>
                                </a>
                            </li>
                            <li class="MediaNav-item">
                                <a href="https://www.pond5.com/stock-images/?media=illustrations" class="MediaNav-link"
                                    data-qa="nav-link-illustrations" data-track-nav-click="Illustrations Link">
                                    <span aria-hidden="true">Illustrations</span>
                                    <span class="u-isHiddenVisually">Illustrations Home</span>
                                </a>
                            </li>
                            <li class="MediaNav-item">
                                <a href="https://www.pond5.com/stock-images/?media=psd" class="MediaNav-link"
                                    data-qa="nav-link-photoshop" data-track-nav-click="Photoshop Link">
                                    <span aria-hidden="true">Photoshop PSD</span>
                                    <span class="u-isHiddenVisually">Photoshop PSD Home</span>
                                </a>
                            </li>
                        </ul>
                    </li> --}}
                </ul>
            </nav>
        </div>
        <div class="Header-searchSection">
            <div class="Header-searchSectionFormWrapper">

                <form class="SiteSearch  SiteSearch--header js-siteSearch js-autocomplete js-siteSearch--header"
                    method="post">
                    <div class="SiteSearch-fields">
                        <button class="SiteSearch-backButton">
                            <i class="SiteSearch-backIcon icon-left-arrow-bold"></i>
                        </button>
                        <div class="SiteSearch-filter ga-globalMediaTypeSearch" data-p5-site-search-filter>
                            <button class="SiteSearch-filterButton">
                                <span class="SiteSearch-filterText js-searchFilterText">Video</span>
                                <i class="SiteSearch-filterIcon icon-down-bold"></i>
                            </button>
                            <ul class="SiteSearch-filterDropdown">
                                <li class="SiteSearch-filterItem">
                                    <button
                                        class="SiteSearch-filterOption js-siteSearchMediaType is-selected  ga-globalMediaTypeOption"
                                        id=search_header_video_filter data-text="Video" data-type="video">
                                        Video </button>
                                </li>
                                <li class="SiteSearch-filterItem">
                                    <button
                                        class="SiteSearch-filterOption SiteSearch-filterOption--nested js-siteSearchMediaType is-selected  ga-globalMediaTypeOption"
                                        id=search_header_footage-creative _filter data-text="Creative Footage"
                                        data-type="video" data-extra-filters='{"editorial":0}'>
                                        Creative Footage </button>
                                </li>
                                <li class="SiteSearch-filterItem">
                                    <button
                                        class="SiteSearch-filterOption SiteSearch-filterOption--nested js-siteSearchMediaType is-selected  ga-globalMediaTypeOption"
                                        id=search_header_footage-news-archival _filter
                                        data-text="News & Archival Footage" data-type="video"
                                        data-extra-filters='{"news_archival":1}'>
                                        News & Archival Footage </button>
                                </li>
                                <li class="SiteSearch-filterItem">
                                    <button
                                        class="SiteSearch-filterOption SiteSearch-filterOption--nested js-siteSearchMediaType is-selected  ga-globalMediaTypeOption"
                                        id=search_header_footage-exclusive _filter data-text="Exclusive Footage"
                                        data-type="video" data-extra-filters='{"exclusive":1}'>
                                        Exclusive Footage </button>
                                </li>
                                <li class="SiteSearch-filterItem">
                                    <button
                                        class="SiteSearch-filterOption SiteSearch-filterOption--nested js-siteSearchMediaType is-selected  ga-globalMediaTypeOption"
                                        id=search_header_vertical-video _filter data-text="Vertical Videos"
                                        data-type="video" data-extra-filters='{"orientation":2}'>
                                        Vertical Videos </button>
                                </li>
                                <li class="SiteSearch-filterItem">
                                    <button
                                        class="SiteSearch-filterOption js-siteSearchMediaType  ga-globalMediaTypeOption"
                                        id=search_header_music_filter data-text="Music Tracks" data-type="music">
                                        Music Tracks </button>
                                </li>
                                <li class="SiteSearch-filterItem">
                                    <button
                                        class="SiteSearch-filterOption js-siteSearchMediaType  ga-globalMediaTypeOption"
                                        id=search_header_sfx_filter data-text="Sound Effects" data-type="sfx">
                                        Sound Effects </button>
                                </li>
                                <li class="SiteSearch-filterItem">
                                    <button
                                        class="SiteSearch-filterOption js-siteSearchMediaType  ga-globalMediaTypeOption"
                                        id=search_header_ae_filter data-text="After Effects" data-type="ae">
                                        After Effects </button>
                                </li>
                                <li class="SiteSearch-filterItem">
                                    <button
                                        class="SiteSearch-filterOption js-siteSearchMediaType  ga-globalMediaTypeOption"
                                        id=search_header_photos_filter data-text="Photos" data-type="photos">
                                        Photos </button>
                                </li>
                                <li class="SiteSearch-filterItem">
                                    <button
                                        class="SiteSearch-filterOption js-siteSearchMediaType  ga-globalMediaTypeOption"
                                        id=search_header_illustrations_filter data-text="Illustrations"
                                        data-type="illustrations">
                                        Illustrations </button>
                                </li>
                                <li class="SiteSearch-filterItem">
                                    <button
                                        class="SiteSearch-filterOption js-siteSearchMediaType  ga-globalMediaTypeOption"
                                        id=search_header_psd_filter data-text="Photoshop PSD" data-type="psd">
                                        Photoshop PSD </button>
                                </li>
                            </ul>
                        </div>
                        <div class="SiteSearch-inputBox FormControlBox">
                            <input id="search_input_header"
                                class="SiteSearch-input FormControlBox-input SiteSearch-input--noBorderFocus ga-globalSearchInput js-siteSearchInput js-siteSearchInput--autocomplete  "
                                type="text" placeholder="Search the world’s largest collection of stock videos..."
                                value="" autocapitalize="off" autocomplete="off" data-first-time-bm="15">
                            <button class="SiteSearch-clearButton js-clearSearchInput">
                                <i class="SiteSearch-clearIcon icon-close"></i>
                            </button>
                            <label class="u-isHiddenVisually" for="search_input_header">Search Input</label>
                        </div>
                        <button type="button"
                            class="SiteSearch-reverseSearch Button Button--icon js-showVissimUploader js-reverseSearchInputIcon "
                            data-location='header' data-bitmask='15'>
                            <div class="SiteSearch-reverseSearchLabel js-reverseSearchInputLabel">
                                <i class="SiteSearch-vissimIcon icon-image-search"></i>
                            </div>
                            <span class="u-isHiddenVisually">Visual Similarity Search</span>
                        </button>
                    </div>
                    <button
                        class="SiteSearch-button SiteSearch-button--mobile Button Button--primary Button--icon Button--small js-siteSearchBtn ga-globalSearchIcon "
                        data-qa="nav_sitesearch_btn">
                        <i class="SiteSearch-buttonIcon Button-icon icon-search" title="Search"></i>
                        <span class="u-isHiddenVisually">Search</span>
                    </button>
                    <button
                        class="SiteSearch-button SiteSearch-button--tablet Button Button--primary js-siteSearchBtn ga-globalSearchIcon "
                        data-qa="nav_sitesearch_desktop">
                        <i class="Button-icon icon-search" title="Search"></i>
                        <span class="Button-text">Search</span>
                    </button>
                </form>
                <script>
                    var selectedMediaType = document.querySelector(".js-siteSearchMediaType.is-selected") || document.querySelector(
                        ".js-siteSearchMediaType");
                    if (selectedMediaType) {
                        P5._search_type = selectedMediaType.textContent.trim();
                        P5._search_type_id = selectedMediaType.getAttribute("id");
                    }
                </script>
            </div>
        </div>
        {{-- <div class="Header-navSection js-navAnimateElement">

            <a href="https://www.pond5.com/contact-us" class="Header-navItem" data-qa="nav_contact_us"
                data-track-nav-click="Contact Us Link">
                Contact Us </a>
            <a href="https://www.pond5.com/pricing" class="Header-navItem" data-qa="nav_pricing"
                data-track-nav-click="Pricing Link">
                Pricing </a>
        </div> --}}
        <div class="Header-loginJoinSection js-navAnimateElement">
            {{-- <div class="Header-loginWrapper">
                <button data-qa="nav_signup"
                    class="Button Button--secondary Button--small Button--round js-signUpLink"
                    data-p5-button-no-animation data-track-nav-click="Join Now Button">
                    Join Now </button>
                <button data-qa="nav_login" class="Header-loginButton Button js-loginLink"
                    data-p5-button-no-animation data-track-nav-click="Log in Button">
                    Log In </button>
            </div> --}}
            <div class="Header-loginWrapperMobile">
                @guest

                    <a class="Button Button--primary " href="{{ route('register') }}">
                        Join Now </a>
                    <a class="Button Button--secondary " href="{{ route('login') }}">
                        Log In </a>
                @endguest

                @auth
                    <a class="Button  border-red-600 rounded-md text-red-600 " href="{{ route('logout') }}">
                        Log Out</a>
                @endauth
            </div>
        </div>
        <div class="js-cartLinkWrapper u-relative">
            <a data-qa="nav_cart_link" class="Header-cartWrapper js-cartLink" aria-label="Go to Cart"
                href="https://www.pond5.com/cart" data-track-nav-click="Cart Link">
                {{-- <i class="Header-cartIcon icon-cart-filled"></i> --}}
                <div class="Header-cartCountWrapper js-cartCountBg is-empty">

                    <div class="Header-cartCount js-cartCount">0</div>
                </div>
                <div class="js-cartAnimation "></div>
            </a>
        </div>
        <div class="Header-mobileButtonsSection">
            <button class="Header-hamburgerIcon HamburgerIcon js-navMobileToggle">
                <span class="u-isHiddenVisually">Mobile navigation</span>
                <span class="HamburgerIcon-left"></span>
                {{-- djdpjdpo --}}
                <span class="HamburgerIcon-right  stroke-gray-300 fill-gray-300"></span>
            </button>
            <button
                class="Header-mobileBackButton icon-left js-toggleMoreMobile  stroke-gray-300 fill-gray-300"></button>
        </div>
    </div>
</header>
