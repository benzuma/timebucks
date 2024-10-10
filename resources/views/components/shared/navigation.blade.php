<header class="Header dsm Container Container--fluid js-navHeader ">
    <div class="Header-gridWrapper js-navAnimateElement">
        <div class="Header-logoSection">
            <a class="Header-logo" href="https://www.pond5.com/" data-track-nav-click="Pond5 Home Link">
                <span class="u-isHiddenVisually">Pond5</span>

                <svg width='100' height='19' viewBox="0 0 93 18">
                    <path fill="#191919"
                        d="M82.664 6.228h2.9c3.535 0 6.718 1.102 6.694 5.337 0 4.025-3.583 5.43-6.6 5.43-3.82 0-6.732-1.38-6.744-5.267v-.538h3.63v.538h.002c0 1.477 1.696 2.038 3.063 2.038.896 0 3.017-.327 3.017-2.2.023-1.826-1.956-2.2-3.064-2.2h-6.32V.426h12.094v3.276h-8.673v2.526zm-16.02 10.555h-6.768V.403h6.767c5.68 0 8.203 3.788 8.203 8.073 0 4.283-2.428 8.307-8.203 8.307zm0-13.08h-3.138v9.712h3.137c3.583 0 4.574-2.623 4.574-4.985 0-2.364-1.132-4.728-4.574-4.728zm-23.28 4.382v8.698H39.69V.18l.516-.09 9.99 8.956V.403h3.677V17.06l-.383.066-10.125-9.04zm-17.036 9.1c-5.28 0-8.913-3.257-8.913-8.592 0-5.337 3.632-8.59 8.913-8.59 5.28 0 8.912 3.253 8.912 8.59 0 5.335-3.63 8.59-8.912 8.59zm0-13.906c-3.137 0-5.307 2.34-5.307 5.313 0 3.066 2.17 5.29 5.308 5.29 3.206 0 5.305-2.248 5.305-5.29 0-2.997-2.1-5.314-5.305-5.314zM7.77 12.15H5.515V8.805H7.77c1.77 0 2.64-1.148 2.64-2.458 0-1.31-.895-2.482-2.64-2.482h-4.1v12.918H-.01V.403h7.78c4.22 0 6.315 2.713 6.315 5.874 0 3.275-2.122 5.827-6.316 5.873z" />
                </svg>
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
                                <a href="{{ route('transactions') }}" class="MediaNav-link"
                                    data-qa="nav-link-news-archival" data-track-nav-click="News & Archival Link">
                                    Transactions </a>
                            </li>

                            <li class="MediaNav-item MediaNav-item--small">
                                <a href="{{ route('team') }}" class="MediaNav-link" data-qa="nav-link-news-archival"
                                    data-track-nav-click="News & Archival Link">
                                    Team</a>
                            </li>

                            <li class="MediaNav-item MediaNav-item--small">
                                <a href="{{ route('withdraw') }}" class="MediaNav-link" data-qa="nav-link-news-archival"
                                    data-track-nav-click="News & Archival Link">
                                    Withdraw</a>
                            </li>

                            <li class="MediaNav-item MediaNav-item--small">
                                <a href="{{ route('home') }}" class="MediaNav-link" data-qa="nav-link-news-archival"
                                    data-track-nav-click="News & Archival Link">
                                    Watch Videos</a>
                            </li>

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
                <a class="Button Button--primary js-signUpLink" data-track-nav-click="Join Now Mobile Button"
                    href="{{ route('register') }}">
                    Join Now </a>
                <a class="Button Button--secondary js-loginLink" data-track-nav-click="Log In Mobile Button"
                    href="{{ route('login') }}">
                    Log In </a>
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
                <span class="HamburgerIcon-right"></span>
            </button>
            <button class="Header-mobileBackButton icon-left js-toggleMoreMobile"></button>
        </div>
    </div>
</header>
