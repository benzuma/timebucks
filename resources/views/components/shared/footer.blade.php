@if (!request()->routeIs(config('app.exclude-footer-routes')))
    <footer class="SiteFooter  js-siteFooter">
        <div class="Container">
            <div class="SiteFooter-topSection">
                {{-- <div class="SiteFooter-dropdownWrapper">
                    <div class="NativeSelectFloatLabel NativeSelectFloatLabel--small">
                        <label class="u-isHiddenVisually" for="languageSelector">Select a language</label>
                        <select id="languageSelector"
                            class="NativeSelectFloatLabel-select js-asyncPreactSelect js-footerSelectLanguage">
                            <option value=".kmLangChange-de_DE">
                                Deutsch </option>
                            <option value=".kmLangChange-en_US" selected="selected">
                                English </option>
                            <option value=".kmLangChange-es_ES">
                                Español </option>
                            <option value=".kmLangChange-fr_FR">
                                Français </option>
                            <option value=".kmLangChange-pt_BR">
                                Português </option>
                            <option value=".kmLangChange-ru_RU">
                                Русский </option>
                        </select>
                        <span class="NativeSelectFloatLabel-icon icon-down"></span>
                    </div>
                </div> --}}
                {{-- <div class="SiteFooter-dropdownWrapper">
                    <div class="NativeSelectFloatLabel NativeSelectFloatLabel--small" data-qa="currency-selector">
                        <label class="u-isHiddenVisually" for="currencySelector">Select a currency</label>
                        <select id="currencySelector"
                            class="NativeSelectFloatLabel-select js-asyncPreactSelect js-currencySelector">
                            <option value="USD" selected="selected">
                                U.S. dollars ($) </option>
                            <option value="AUD">
                                Australian dollars (AUD $) </option>
                            <option value="BRL">
                                Brazilian reais (R$) </option>
                            <option value="GBP">
                                British pounds (£) </option>
                            <option value="CAD">
                                Canadian dollars (CAD $) </option>
                            <option value="CNY">
                                Chinese yuan (¥) </option>
                            <option value="CZK">
                                Czech korunas (Kč) </option>
                            <option value="EUR">
                                Euros (€) </option>
                            <option value="JPY">
                                Japanese yen (¥) </option>
                            <option value="TWD">
                                New Taiwan dollars (NT$) </option>
                            <option value="PLN">
                                Polish zloty (zł) </option>
                            <option value="SGD">
                                Singapore dollars (SGD $) </option>
                            <option value="SEK">
                                Swedish kronor (kr) </option>
                            <option value="CHF">
                                Swiss francs (Fr.) </option>
                        </select>
                        <span class="NativeSelectFloatLabel-icon icon-down"></span>
                    </div>
                </div> --}}
            </div>

            <div class="SiteFooter-linksSection">
                <nav class="FooterNavGrid FooterNavGrid:dsktp Collapse Collapse--light" aria-label="Site footer">
                    <section class="FooterNavGrid-company Collapse-item SiteFooter-item">
                        <input type="checkbox" id="collapse_company" class="Collapse-input">
                        <label for="collapse_company" class="Collapse-label SiteFooter-label">
                            Company <i class="Collapse-arrow SiteFooter-arrow icon-down"></i>
                        </label>
                        <ul class="Collapse-content SiteFooter-content">
                            <li><a class="SiteFooter-navLink is-narrow is-narrow--pulledLeft"
                                    href="{{ config('app.url') }}/about-us" target="_self">About Us</a></li>
                            {{-- <li><a class="SiteFooter-navLink is-narrow is-narrow--pulledLeft"
                                    href="{{config('app.name')}}/legal" target="_self">Legal</a></li>
                            <li><a class="SiteFooter-navLink is-narrow is-narrow--pulledLeft"
                                    href="https://explore.pond5.com/careers/" target="_self">Careers</a></li> --}}
                        </ul>
                    </section>
                    <section class="FooterNavGrid-help Collapse-item SiteFooter-item Collapse-item--paddingTopDesktop">
                        <input type="checkbox" id="collapse_help" class="Collapse-input">
                        <label for="collapse_help" class="Collapse-label SiteFooter-label">
                            Help <i class="Collapse-arrow SiteFooter-arrow icon-down"></i>
                        </label>
                        <ul class="Collapse-content SiteFooter-content">
                            <li><a class="SiteFooter-navLink is-narrow is-narrow--pulledLeft"
                                    href="{{ config('app.url') }}/contact-us" target="_self">Contact us</a></li>
                            {{-- <li><a class="SiteFooter-navLink is-narrow is-narrow--pulledLeft"
                                    href="https://help.pond5.com/hc/en-us/" target="_self">Help Center</a></li>
                            <li><a class="SiteFooter-navLink is-narrow is-narrow--pulledLeft"
                                    href="https://explore.pond5.com/web-accessibility/" target="_self">Accessibility</a>
                            </li> --}}
                        </ul>
                    </section>
                    <section class="FooterNavGrid-mediaType Collapse-item SiteFooter-item">
                        <input type="checkbox" id="collapse_mediaType" class="Collapse-input">
                        <label for="collapse_mediaType" class="Collapse-label SiteFooter-label">
                            Media type <i class="Collapse-arrow SiteFooter-arrow icon-down"></i>
                        </label>
                        <ul class="Collapse-content SiteFooter-content">
                            <li><a class="SiteFooter-navLink is-narrow is-narrow--pulledLeft"
                                    href="{{ config('app.url') }}/stock-footage/" target="_self">Footage</a></li>
                            {{-- <li><a class="SiteFooter-navLink is-narrow is-narrow--pulledLeft"
                                    href="{{config('app.name')}}/royalty-free-music/" target="_self">Music</a></li>
                            <li><a class="SiteFooter-navLink is-narrow is-narrow--pulledLeft"
                                    href="{{config('app.name')}}/after-effects/" target="_self">After Effects</a>
                            </li>
                            <li><a class="SiteFooter-navLink is-narrow is-narrow--pulledLeft"
                                    href="{{config('app.name')}}/sound-effects/" target="_self">Sound Effects</a>
                            </li>
                            <li><a class="SiteFooter-navLink is-narrow is-narrow--pulledLeft"
                                    href="{{config('app.name')}}/stock-images/" target="_self">Photos</a></li>
                            <li><a class="SiteFooter-navLink is-narrow is-narrow--pulledLeft"
                                    href="{{config('app.name')}}/stock-images/" target="_self">Illustrations</a>
                            </li> --}}


                        </ul>
                    </section>
                    <section class="FooterNavGrid-featuredCollections Collapse-item SiteFooter-item">
                        <input type="checkbox" id="collapse_featuredCollections" class="Collapse-input">
                        <label for="collapse_featuredCollections" class="Collapse-label SiteFooter-label">
                            Featured collections <i class="Collapse-arrow SiteFooter-arrow icon-down"></i>
                        </label>
                        <ul class="Collapse-content SiteFooter-content">
                            <li>
                                <a class="SiteFooter-navLink is-narrow is-narrow--pulledLeft"
                                    href="{{ config('app.url') }}/search?kw=&media=footage&exclusive=1" target="_self">
                                    <span class="u-isHiddenVisually">Visit the following collection page -
                                        Exclusive</span>
                                    <span aria-hidden="true">Exclusive</span>
                                </a>
                            </li>
                            {{-- <li>
                                <a class="SiteFooter-navLink is-narrow is-narrow--pulledLeft"
                                    href="{{config('app.name')}}/editorial" target="_self">
                                    <span class="u-isHiddenVisually">Visit the following collection page -
                                        Editorial</span>
                                    <span aria-hidden="true">Editorial</span>
                                </a>
                            </li>
                            <li>
                                <a class="SiteFooter-navLink is-narrow is-narrow--pulledLeft"
                                    href="{{config('app.name')}}/archival" target="_self">
                                    <span class="u-isHiddenVisually">Visit the following collection page -
                                        Archival</span>
                                    <span aria-hidden="true">Archival</span>
                                </a>
                            </li>
                            <li>
                                <a class="SiteFooter-navLink is-narrow is-narrow--pulledLeft"
                                    href="{{config('app.name')}}/free" target="_self">
                                    <span class="u-isHiddenVisually">Visit the following collection page - Free
                                        Media</span>
                                    <span aria-hidden="true">Free Media</span>
                                </a>
                            </li> --}}
                        </ul>
                    </section>
                    <section class="FooterNavGrid-buyerResources Collapse-item SiteFooter-item">
                        <input type="checkbox" id="collapse_buyerResources" class="Collapse-input">
                        <label for="collapse_buyerResources" class="Collapse-label SiteFooter-label">
                            Buyer Resources <i class="Collapse-arrow SiteFooter-arrow icon-down"></i>
                        </label>
                        <ul class="Collapse-content SiteFooter-content">
                            <li><a class="SiteFooter-navLink is-narrow is-narrow--pulledLeft"
                                    href="{{ config('app.url') }}/pricing" target="_self">Pricing</a></li>
                            {{-- <li><a class="SiteFooter-navLink is-narrow is-narrow--pulledLeft"
                                    href="https://help.pond5.com/hc/en-us/articles/360029928151" target="_self">Best
                                    price
                                    guarantee</a></li>
                            <li><a class="SiteFooter-navLink is-narrow is-narrow--pulledLeft"
                                    href="{{config('app.name')}}/our-licenses" target="_self">Our Licenses</a></li>
                            <li><a class="SiteFooter-navLink is-narrow is-narrow--pulledLeft"
                                    href="{{config('app.name')}}/credit-packages" target="_self">Credit packs</a>
                            </li>
                            <li><a class="SiteFooter-navLink is-narrow is-narrow--pulledLeft"
                                    href="{{config('app.name')}}/subscriptions" target="_self">Subscriptions</a>
                            </li>
                            <li><a class="SiteFooter-navLink is-narrow is-narrow--pulledLeft"
                                    href="https://explore.pond5.com/enterprise/" target="_self">Enterprise</a>
                            </li>
                            <li><a class="SiteFooter-navLink is-narrow is-narrow--pulledLeft"
                                    href="https://explore.pond5.com/free-quote/" target="_self">Free project
                                    help</a>
                            </li> --}}
                        </ul>
                    </section>
                    <section class="FooterNavGrid-contributor Collapse-item SiteFooter-item">
                        <input type="checkbox" id="collapse_contributor" class="Collapse-input">
                        <label for="collapse_contributor" class="Collapse-label SiteFooter-label">
                            Contributor <i class="Collapse-arrow SiteFooter-arrow icon-down"></i>
                        </label>
                        <ul class="Collapse-content SiteFooter-content">
                            <li><a class="SiteFooter-navLink is-narrow is-narrow--pulledLeft"
                                    href="{{ config('app.url') }}/sell-stock-footage" target="_self">Sell Your
                                    Media</a>
                            </li>
                            {{-- <li><a class="SiteFooter-navLink is-narrow is-narrow--pulledLeft"
                                    href="{{config('app.name')}}/community" target="_self">{{config('app.name')}}Forums</a></li>
                            <li><a class="SiteFooter-navLink is-narrow is-narrow--pulledLeft"
                                    href="https://contributor.pond5.com/" target="_blank">Contributor Portal</a>
                            </li>
                            <li><a class="SiteFooter-navLink is-narrow is-narrow--pulledLeft"
                                    href="https://contributor.pond5.com/data-trends/footage/" target="_blank">Data
                                    &
                                    Trends</a></li> --}}
                        </ul>
                    </section>
                    <section
                        class="FooterNavGrid-servicesTools Collapse-item SiteFooter-item Collapse-item--paddingTopDesktop">
                        <input type="checkbox" id="collapse_servicesTools" class="Collapse-input">
                        <label for="collapse_servicesTools" class="Collapse-label SiteFooter-label">
                            Services & Tools <i class="Collapse-arrow SiteFooter-arrow icon-down"></i>
                        </label>
                        <ul class="Collapse-content SiteFooter-content">
                            <li><a class="SiteFooter-navLink is-narrow is-narrow--pulledLeft"
                                    href="{{ config('app.url') }}/api" target="_self">{{ config('app.name') }}API</a>
                            </li>
                        </ul>
                    </section>
                    <section class="FooterNavGrid-community Collapse-item SiteFooter-item">
                        <input type="checkbox" id="collapse_community" class="Collapse-input">
                        <label for="collapse_community" class="Collapse-label SiteFooter-label">
                            Community <i class="Collapse-arrow SiteFooter-arrow icon-down"></i>
                        </label>
                        <ul class="Collapse-content SiteFooter-content">
                            <li><a class="SiteFooter-navLink is-narrow is-narrow--pulledLeft"
                                    href="{{ config('app.url') }}/referral" target="_self">Refer & Earn</a></li>
                            {{-- <li><a class="SiteFooter-navLink is-narrow is-narrow--pulledLeft" rel='noopener noreferrer'
                                    href="https://blog.pond5.com" target="_blank">Blog</a>
                            </li>
                            <li><a class="SiteFooter-navLink is-narrow is-narrow--pulledLeft"
                                    rel='noopener noreferrer' href="https://www.facebook.com/pond5"
                                    target="_blank">Facebook</a></li>
                            <li><a class="SiteFooter-navLink is-narrow is-narrow--pulledLeft"
                                    rel='noopener noreferrer' href="https://www.instagram.com/pond5official/"
                                    target="_blank">Instagram</a></li>
                            <li><a class="SiteFooter-navLink is-narrow is-narrow--pulledLeft"
                                    rel='noopener noreferrer' href="https://twitter.com/pond5"
                                    target="_blank">Twitter</a></li>
                            <li><a class="SiteFooter-navLink is-narrow is-narrow--pulledLeft"
                                    rel='noopener noreferrer' href="https://www.youtube.com/user/pond5"
                                    target="_blank">Youtube</a></li>
                            <li><a class="SiteFooter-navLink is-narrow is-narrow--pulledLeft"
                                    rel='noopener noreferrer' href="https://www.linkedin.com/company/pond5/"
                                    target="_blank">Linkedin</a></li> --}}
                        </ul>
                        {{ config('app.url') }}
                    </section>
                </nav>
            </div>

            <div class="SiteFooter-bottomLinks">
                <div class="SiteFooter-legal">
                    © 2024 {{ config('app.name') }}Inc. |
                    <a class="SiteFooter-legalPrivacyLink Link--dark" target="_blank"
                        href="{{ config('app.url') }}/legal/privacy"> Your Privacy Rights</a>
                    <div class="SiteFooter-legalBrand">
                        <a class="SiteFooter-legalShutterstockLink Link--dark" aria-label="Shutterstock"
                            href="https://www.shutterstock.com/" target="_blank"><i
                                class="SiteFooter-legalShutterstockLogo icon-shutterstock"></i></a>
                        <span class="SiteFooter-legalBrandText">{{ config('app.name') }}is a Shutterstock brand</span>
                    </div>
                </div>
                <div class="SiteFooter-trustpilot js-trustpilotFooterWrapper">
                    <!-- TrustBox widget - Micro Combo -->
                    <div class="trustpilot-widget" data-locale="en-US" data-template-id="5419b6ffb0d04a076446a9af"
                        data-businessunit-id="491dfc3a000064000503e94a" data-style-height="40px"
                        data-style-width="100%" data-theme="dark">
                        <a href="https://www.trustpilot.com/review/www.pond5.com" aria-label="Trustpilot Review"
                            target="_blank" rel="noopener noreferrer">Visit Pond5's Trustpilot page</a>
                    </div>
                    <!-- End TrustBox widget -->
                </div>
            </div>
        </div>
    </footer>
@endif
