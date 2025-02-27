@component('layouts.app')
    <div class="main CmsEnabled js-isCms " id="main" role="main">

        <div>
            <article class="PromoBanner js-promoBanner">
                <div class="Container">
                    <div class="PromoBanner-text">
                        <p>Earn 0.75USD for every minute you watch our content</p>
                    </div>
                    <i data-qa="promo_close" class="PromoBanner-close icon-close js-promoBannerClose"></i>
                </div>
            </article>
            <section class="Hero Hero--search js-cmsHeroSearch  ">
                <div class="Hero-wrapper">
                    <div class="Container">
                        <div class="Hero-content">
                            <h1 class="Hero-heading">
                                Explore our paid content, widen our sponsor view capacity and network. </h1>
                            <div class="Hero-subHeading">
                                <p>Discover authentic, high quality content you can't find anywhere else.</p>
                            </div>


                            <div class="  inline-flex">
                                <form action="{{ route('search-results') }}" class=" inline-flex">


                                    <input type="text" class="   text-gray-900 rounded-l-md border-0 " name="search"
                                        placeholder="Search my favourite">
                                    <button class=" bg-slate-900 px-3 rounded-r-md" type="submit">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="size-6">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                                        </svg>

                                    </button>
                                </form>
                            </div>
                            {{-- <div class="Hero-search dsm">
                                <form class="SiteSearch  js-siteSearch js-autocomplete " method="post">
                                    <div class="SiteSearch-fields">
                                        <button class="SiteSearch-backButton">
                                            <i class="SiteSearch-backIcon icon-left-arrow-bold"></i>
                                        </button>
                                        <div class="SiteSearch-filter SiteSearch-filter--disabled"
                                            data-p5-site-search-filter>
                                            <span class="SiteSearch-filterText">
                                                Footage </span>
                                        </div>
                                        <div class="SiteSearch-inputBox FormControlBox">
                                            <input id="search_input_default"
                                                class="SiteSearch-input FormControlBox-input SiteSearch-input--noBorderFocus ga-globalSearchInput js-siteSearchInput js-siteSearchInput--autocomplete  js-searchInputOnScroll"
                                                type="text" value="">
                                            <button class="SiteSearch-clearButton js-clearSearchInput">
                                                <i class="SiteSearch-clearIcon icon-close"></i>
                                            </button>
                                            <label class="u-isHiddenVisually" for="search_input_default">Search
                                                Input</label>
                                        </div>
                                        <button type="button"
                                            class="SiteSearch-reverseSearch Button Button--icon js-showVissimUploader js-reverseSearchInputIcon "
                                            data-location='default' data-bitmask='15'>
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
                            </div> --}}
                            {{-- <section class="Hero-searchTerms">
                                <span class="Hero-searchTermsHeading">Popular Searches:</span>
                                <a class="Tag Tag--dark" data-qa="footage_vlp_popular_search_0"
                                    href="https://www.pond5.com/search?kw=4k&media=footage">4K</a>
                                <a class="Tag Tag--dark" data-qa="footage_vlp_popular_search_1"
                                    href="https://www.pond5.com/search?kw=timelapse&media=footage">Timelapse</a>
                                <a class="Tag Tag--dark" data-qa="footage_vlp_popular_search_2"
                                    href="https://www.pond5.com/search?kw=people&media=footage">People</a>
                                <a class="Tag Tag--dark" data-qa="footage_vlp_popular_search_3"
                                    href="https://www.pond5.com/search?kw=nature&media=footage">Nature</a>
                                <a class="Tag Tag--dark" data-qa="footage_vlp_popular_search_4"
                                    href="https://www.pond5.com/search?kw=technology&media=footage">Technology</a>
                                <a class="Tag Tag--dark" data-qa="footage_vlp_popular_search_5"
                                    href="https://www.pond5.com/search?kw=background&media=footage">Background</a>
                            </section> --}}
                        </div>
                    </div>
                    <div class="Hero-backgroundWrapper ">
                        <video class="Hero-video js-footageHeroVideo" preload="auto" muted playsinline aria-hidden="true">
                            <source src="https://c.pond5.com/stock_videos_thats_not_stocky_1ad6d5a2f6.mp4" type="video/mp4">
                            <source src="https://c.pond5.com/stock_videos_thats_not_stocky_1ad6d5a2f6.mp4" type="video/mp4">
                            Your browser does not support the HTML5 video tag.
                        </video>
                    </div>
                    <div class="Hero-arcOverlay  bg-gradient-to-r  from-[#202020] via-[#696778] to-[#3329a8]"></div>
                </div>
            </section>

            {{-- {{ dd($data) }} --}}
            @component('components.video-groups', ['data' => $data])
            @endcomponent

            {{-- COLLECTIONS --}}
            {{-- @component('components.collections')
            @endcomponent --}}
            {{--
            @component('components.historics')
            @endcomponent --}}

            {{-- <article class="Section Trustpilot  u-isHiddenVisually js-trustpilotComponent">
                <div class="Trustpilot-headerWrap">
                    <div class="Container">
                        <h2 class="Section-title">
                            Our newest customer reviews </h2>
                        <div class="Section-subtitle">
                            Don't take it from us. See what real {{config('app.name')}}customers have to say. </div>
                    </div>
                </div>
                <div class="Trustpilot-widgetWrap">
                    <div class="Container">
                        <div class="Trustpilot-widget trustpilot-widget" data-locale="en-US"
                            data-template-id="54ad5defc6454f065c28af8b" data-businessunit-id="491dfc3a000064000503e94a"
                            data-style-height="300px" data-style-width="100%" data-theme="light" data-tags="footage_widget"
                            data-stars="4,5" data-review-languages="en" data-font-family="Karla" data-text-color="#1E1927">
                            <a href="https://www.trustpilot.com/review/www.pond5.com" target="_blank" rel="noopener">Visit
                                Pond5's Trustpilot page</a>
                        </div>
                    </div>
                </div>
            </article> --}}
        </div>
    </div>

@endcomponent
