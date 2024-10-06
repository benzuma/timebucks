@foreach ($data['categories'] as $category)
    <section class="Section PopularItems">
        <div class="Container">
            <h2 class="Section-title">{{ $category['name'] }}</h2>
            <div class="Section-subtitle">
                <p>Explore our library of over 43 million stock videos, including 4k and HD, to find the perfect
                    video for your project.</p>
            </div>
            <div class="u-isHidden">
                <svg id="IconSvg--exclusive-badge-standalone" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 169 38"
                    xmlns:xlink="http://www.w3.org/1999/xlink" aria-label="Exclusive artist badge">
                    <defs>
                        <polygon id="a" points="0 37.156 168.428 37.156 168.428 .362 0 .362" />
                    </defs>
                    <g fill="none" fill-rule="evenodd">
                        <polygon stroke="#FFFFFF" stroke-width="3.498"
                            points="1.748 35.901 166.681 35.901 166.681 2.582 1.748 2.582" />
                        <polygon fill="#FFFFFF" points="145.796 18.231 150.072 18.231 149.37 20.145 145.796 20.145" />
                        <polygon fill="#FFFFFF"
                            points="142.158 13.652 142.158 24.723 151.746 24.723 151.047 22.809 143.99 22.809 143.99 15.566 151.045 15.566 151.746 13.652" />
                        <polygon fill="#FFFFFF" points="20.32 18.231 24.596 18.231 23.894 20.145 20.32 20.145" />
                        <polygon fill="#FFFFFF"
                            points="16.682 13.652 16.682 24.723 26.269 24.723 25.57 22.809 18.514 22.809 18.514 15.566 25.569 15.566 26.269 13.652" />
                        <polygon fill="#FFFFFF"
                            points="41.778 24.781 39.082 24.781 36.492 20.593 33.903 24.781 31.374 24.781 35.068 19.071 31.61 13.709 34.215 13.709 36.614 17.693 38.967 13.709 41.511 13.709 38.015 19.2" />
                        <g transform="translate(0 .482)">
                            <path fill="#FFFFFF"
                                d="M53.0845985,15.0217378 C52.1954377,15.0217378 51.5083975,15.3536044 51.0200809,16.0173378 C50.5326136,16.6810711 50.2888799,17.6065822 50.2888799,18.7930267 C50.2888799,21.2621822 51.2213523,22.49676 53.0845985,22.49676 C53.865905,22.49676 54.8128146,22.3016933 55.9253271,21.9132489 L55.9253271,23.8824933 C55.0115382,24.2608044 53.989895,24.44996 52.8629452,24.44996 C51.2434327,24.44996 50.0043824,23.9618711 49.1466437,22.9848489 C48.288905,22.0078267 47.8600357,20.6052044 47.8600357,18.7778267 C47.8600357,17.6268489 48.0706487,16.6185822 48.4918749,15.7521822 C48.913101,14.8866267 49.5186136,14.2228933 50.3075633,13.7609822 C51.0973623,13.2982267 52.0230407,13.0676933 53.0845985,13.0676933 C54.1656889,13.0676933 55.2527241,13.3277822 56.3440055,13.84796 L55.5822317,15.7564044 C55.166101,15.5596489 54.7474226,15.3882267 54.3261965,15.2412933 C53.9041211,15.09436 53.4905382,15.0217378 53.0845985,15.0217378" />
                            <polygon fill="#FFFFFF"
                                points="64.189 24.299 64.189 13.227 66.55 13.227 66.55 22.36 71.066 22.36 71.066 24.299" />
                            <path fill="#FFFFFF"
                                d="M87.7220402 13.2268711L87.7220402 20.3911378C87.7220402 21.20856 87.5377538 21.9254933 87.1700302 22.5419378 86.8014573 23.1575378 86.2698291 23.6295822 85.5742965 23.9580711 84.8779146 24.28656 84.0566935 24.4503822 83.1063869 24.4503822 81.6745578 24.4503822 80.5628945 24.0855822 79.771397 23.3559822 78.978201 22.6263822 78.5824523 21.6282489 78.5824523 20.3607378L78.5824523 13.2268711 80.9365628 13.2268711 80.9365628 20.0043822C80.9365628 20.8581156 81.1089598 21.4838489 81.4537538 21.8824267 81.7985477 22.2818489 82.3700905 22.4811378 83.1675327 22.4811378 83.9394975 22.4811378 84.4991508 22.28016 84.8464925 21.8790489 85.1946834 21.4779378 85.3687789 20.8479822 85.3687789 19.9891822L85.3687789 13.2268711 87.7220402 13.2268711zM103.156156 21.2239289C103.156156 22.2237511 102.794377 23.0116178 102.07082 23.5866844 101.347262 24.1617511 100.340905 24.4497067 99.0509 24.4497067 97.8636538 24.4497067 96.8114377 24.2284622 95.8976487 23.78344L95.8976487 21.60224C96.6492317 21.9357956 97.2853171 22.1705511 97.805905 22.3073511 98.326493 22.4433067 98.8020709 22.5108622 99.2343372 22.5108622 99.7515281 22.5108622 100.148975 22.4129067 100.42583 22.2161511 100.701835 22.0193956 100.840262 21.7263733 100.840262 21.3379289 100.840262 21.1200622 100.779965 20.9275289 100.658523 20.75864 100.536232 20.5889067 100.357041 20.4267733 100.12095 20.2697067 99.8848598 20.1134844 99.4041864 19.8635289 98.6780809 19.51984 97.9978347 19.2014844 97.4865884 18.89664 97.1468899 18.6036178 96.8063422 18.3105956 96.5345834 17.9702844 96.3324628 17.58184 96.129493 17.1925511 96.0267342 16.73824 96.0267342 16.2180622 96.0267342 15.2385067 96.3613372 14.4683733 97.0288447 13.9085067 97.6963523 13.3477956 98.6194829 13.06744 99.7973874 13.06744 100.376573 13.06744 100.928583 13.13584 101.454267 13.2717956 101.979101 13.4085956 102.529413 13.6002844 103.103503 13.8477067L102.34088 15.6725511C101.747257 15.4301956 101.256392 15.2613067 100.867438 15.1658844 100.479332 15.0696178 100.096322 15.0214844 99.7209553 15.0214844 99.275101 15.0214844 98.9311563 15.1253511 98.6933673 15.33224 98.4547291 15.5391289 98.3349854 15.8093511 98.3349854 16.1420622 98.3349854 16.3497956 98.3833925 16.5296622 98.4793573 16.6841956 98.5761714 16.8378844 98.7298849 16.9865067 98.940498 17.1309067 99.1511111 17.2744622 99.6504678 17.5328622 100.437719 17.9069511 101.478046 18.4017956 102.191413 18.8983289 102.57697 19.3948622 102.962528 19.89224 103.156156 20.5019289 103.156156 21.2239289" />
                            <mask id="b" fill="white">
                                <use xlink:href="#a" />
                            </mask>
                            <polygon fill="#FFFFFF" points="113.022 24.298 115.383 24.298 115.383 13.227 113.022 13.227"
                                mask="url(#b)" />
                            <path fill="#FFFFFF"
                                d="M132.412859,13.2268711 L134.796693,13.2268711 L131.011603,24.2983822 L128.436688,24.2983822 L124.659241,13.2268711 L127.043075,13.2268711 L129.138165,19.8152267 C129.254512,20.2045156 129.375105,20.6571378 129.499095,21.1747822 C129.623934,21.6924267 129.701216,22.05216 129.731788,22.2539822 C129.786989,21.7895378 129.97807,20.9763378 130.303331,19.8152267 L132.412859,13.2268711 Z"
                                mask="url(#b)" />
                        </g>
                    </g>
                </svg>
            </div>
            <div class="PreviewsGrid-grid js-searchResultsList">
                @foreach ($category['videos'] as $video)
                    <div
                        class=" PopularItems-searchItem PreviewsGrid-item PopularItems-searchItem--cms  u-relative js-searchResultItem">


                        <div itemscope itemtype="http://schema.org/VideoObject">
                            <meta itemprop="thumbnailURL"
                                content="https://images.pond5.com/low-drone-flight-4k-over-footage-109594799_iconl.jpeg" />
                            <meta itemprop="description"
                                content="low drone flight 4k over autumn trees on a sunny fall day">
                            <meta itemprop="name"
                                content   ="low drone flight 4k over autumn trees on a sunny fall day">
                            <meta itemprop="uploadDate" content="2019-06-12T07:55:04Z">
                            <meta itemprop="contentUrl"
                                content="https://videos.pond5.com/low-drone-flight-4k-over-footage-109594799_main_xxl.mp4">
                            <meta itemprop="sourceOrganization" content="Pond5">
                            <meta itemprop="license" content="https://www.pond5.com/our-licenses">
                            <meta itemprop="acquireLicensePage"
                                content="{{ route('watch-video', ['id' => $video->id]) }}">

                            <div class="SearchResultDSM-playBtnWrapper">
                                <div class="SearchResultDSM-playBtn u-isHidden js-thumbPlayBtn"></div>
                            </div>
                            <a data-engine="db" title="Low Drone Flight 4K Over Autumn Trees On A Sunny Fall Day"
                                aria-label="Low Drone Flight 4K Over Autumn Trees On A Sunny Fall Day"
                                class="SearchResultDSM SearchResultDSM--large Link--dark p5_video js-searchResult js-searchResultLarge js-awProductLink  image-loaded"
                                href="{{ route('watch-video', ['id' => $video->id]) }}"
                                formats_data="{&quot;id&quot;:109594799,&quot;oid&quot;:109594799,&quot;title&quot;:&quot;Low Drone Flight 4K Over Autumn Trees On A Sunny Fall Day&quot;,&quot;vs&quot;:10,&quot;gtmCategory&quot;:&quot;Video&quot;,&quot;xs&quot;:640,&quot;ys&quot;:360,&quot;x&quot;:3840,&quot;y&quot;:2160,&quot;p&quot;:1,&quot;artistname&quot;:&quot;BlackBoxGuild&quot;,&quot;prang&quot;:&quot;$159 - $79&quot;,&quot;usd_lo&quot;:159,&quot;usd_hi&quot;:79,&quot;sf&quot;:null,&quot;ed&quot;:0,&quot;cp&quot;:0,&quot;titleEng&quot;:&quot;low drone flight 4k over autumn trees on a sunny fall day&quot;,&quot;puid&quot;:749714,&quot;cat&quot;:&quot;Footage\/2019-06-12&quot;,&quot;variant&quot;:&quot;4K+&quot;,&quot;isFree&quot;:false,&quot;isSubscription&quot;:true,&quot;discountPrang&quot;:&quot;$159 - $79&quot;,&quot;isEditorial&quot;:false,&quot;hasSingleUseLicense&quot;:&quot;f&quot;,&quot;subscriberDownloadable&quot;:false,&quot;isSensitive&quot;:false,&quot;artistExclusive&quot;:false,&quot;isFreshItem&quot;:false,&quot;searchTrackingId&quot;:&quot;fb9ca2f7-f9ea-4251-90e7-8fe881a5779c&quot;,&quot;isExclusive&quot;:false,&quot;isVR360&quot;:false,&quot;isStereoscopic&quot;:false,&quot;isFreeOfTheWeek&quot;:false}"
                                data-p5-item-id='109594799'
                                data-item-detail="{&quot;previewData&quot;:{&quot;item_id&quot;:109594799,&quot;category&quot;:&quot;video&quot;,&quot;title&quot;:&quot;low drone flight 4k over autumn trees on a sunny fall day&quot;,&quot;artist_name&quot;:&quot;BlackBoxGuild&quot;,&quot;artist_avatar&quot;:&quot;&quot;,&quot;artist_url&quot;:&quot;&quot;,&quot;aspect_quotient&quot;:1.7777777777777777,&quot;img_thumbnail_url&quot;:&quot;https:\/\/images.pond5.com\/low-drone-flight-4k-over-footage-109594799_icon.jpeg&quot;,&quot;alt&quot;:&quot;&quot;,&quot;item_url&quot;:{&quot;m4v&quot;:&quot;https:\/\/videos.pond5.com\/low-drone-flight-4k-over-footage-109594799_main_xxl.mp4&quot;,&quot;webmv&quot;:&quot;https:\/\/videos.pond5.com\/low-drone-flight-4k-over-footage-109594799_xl.webm&quot;},&quot;img_medium_url&quot;:&quot;https:\/\/images.pond5.com\/low-drone-flight-4k-over-footage-109594799_iconl.jpeg&quot;,&quot;pondurl&quot;:&quot;https:\/\/www.pond5.com\/stock-footage\/item\/109594799-low-drone-flight-4k-over-autumn-trees-sunny-fall-day&quot;},&quot;downloadPreviewText&quot;:&quot;Download a Preview&quot;,&quot;downloadPreviewUrl&quot;:&quot;https:\/\/p5cdnp.s3.amazonaws.com\/109594799_main_xxl.mp4?response-content-disposition=attachment%3B%20filename%3D109594799-low-drone-flight-4k-over-autum.mp4&amp;response-content-type=application%2Foctet-stream&amp;AWSAccessKeyId=AKIAQMGEJUB3YTCV6SWF&amp;Expires=1726148419&amp;Signature=mhP6ltJnXNQR65n03fIp6dGDMjk%3D&quot;,&quot;downloadStillUrl&quot;:&quot;https:\/\/p5iconsp.s3.amazonaws.com\/109594799_prevstill.jpeg?response-content-disposition=attachment%3B%20filename%3D109594799-low-drone-flight-4k-over-autum.jpg&amp;response-content-type=application%2Foctet-stream&amp;AWSAccessKeyId=AKIAQMGEJUB3YTCV6SWF&amp;Expires=1726148419&amp;Signature=H6QRYEQhgYYPT%2FYQ3AeprV8Dl%2Fc%3D&quot;,&quot;downloadStatus&quot;:&quot;&quot;,&quot;bestFormatIndex&quot;:0,&quot;visibility&quot;:{&quot;mediaHeaderMode&quot;:null,&quot;mediaHeader&quot;:true,&quot;socialButtons&quot;:true,&quot;addToCartBtnMode&quot;:null,&quot;addToCartBtn&quot;:true,&quot;playerMode&quot;:null,&quot;player&quot;:true,&quot;notAvailableMsg&quot;:false,&quot;formatsBoxMode&quot;:null,&quot;formatsBox&quot;:true}}"
                                data-p5-formats='[{&quot;pic_objectid&quot;:109594799,&quot;title&quot;:&quot;&quot;,&quot;vs&quot;:10,&quot;formatDetails&quot;:&quot;&quot;,&quot;currency&quot;:&quot;USD&quot;,&quot;extension&quot;:&quot;&quot;,&quot;idForAddToCart&quot;:&quot;&quot;,&quot;isChecked&quot;:true,&quot;priceUsd&quot;:&quot;0&quot;,&quot;showSubscriptionDownload&quot;:true,&quot;showOverDownloadLimitMsg&quot;:false,&quot;proTrack&quot;:false,&quot;isInSubscription&quot;:true}]'
                                data-item-type="footage" item_id='109594799'
                                data-item-media-url='https://image-prod.iol.co.za/16x9/800/?source=https://iol-prod.appspot.com/image/32b6f5b1cc2f2055408b4f90231c500b5496ae60/2000&operation=CROP&offset=0x0&resize=2000x1125'
                                data-video-src="https://image-prod.iol.co.za/16x9/800/?source=https://iol-prod.appspot.com/image/32b6f5b1cc2f2055408b4f90231c500b5496ae60/2000&operation=CROP&offset=0x0&resize=2000x1125"
                                data-video-styles="width: 100%; left: 0%; right: 0%;">
                                <div class="SearchResultDSM-thumb " title="">

                                    <div class="SearchResultDSM-thumbRatio"></div>
                                    <div class="js-previewMediaWrapper">
                                        <!-- spinner while video loads -->
                                        <div class="SearchResultDSM-loadingVideo u-isHidden js-loadingVideo">
                                            <div></div>
                                            <div></div>
                                            <div></div>
                                            <div></div>
                                        </div>
                                        <!-- End of spinner while video loads -->
                                        <div class="SearchResultDSM-loadingSpinner js-searchSpinner">
                                            <div class='Spinner Spinner--inline Spinner--light'
                                                data-p5-component='{"type":"inline","theme":"light"}'>
                                                <div class="Spinner-inner"></div>
                                            </div>
                                        </div>
                                        <img data-qa="footage_vlp_popular_items_thumbnail-"
                                            class="SearchResultDSM-thumbImg js-thumbImg  " fetchpriority='high'
                                            src="https://img.youtube.com/vi/{{ $video['code'] }}/maxresdefault.jpg"
                                            alt="Low drone flight 4k over autumn trees on a sunny fall day Stock Footage"
                                            style="width: 100%; left: 0%; right: 0%;">
                                    </div>
                                    <div class="SearchResultDSM-metadataWrapper is-subscription">
                                        <div class="SearchResultDSM-metadataInnerWrapper">
                                            <div class="SearchResultDSM-metadata js-metadata is-footage">
                                                <div lang="en"
                                                    class="SearchResultDSM-metadata--title js-titleText">Low
                                                    Drone
                                                    Flight 4K Over Autumn Trees On A Sunny Fall Day</div>
                                                <div class="SearchResultDSM-metadata--duration">00:10</div>
                                                <div class="SearchResultDSM-metadata--price js-itemPrice"></div>
                                            </div>
                                            <div class="SearchResultDSM-metadataVideo">
                                                <div class="SearchResultDSM-metadata--videoFormats js-itemFormats">
                                                </div>
                                                <div class="SearchResultDSM-metadata--vissim">
                                                    <div
                                                        class="SearchResultDSM-vissimButtonLight js-visualSimilaritySortBtn js-ignoreProductClicked">
                                                        <div class="SearchResultDSM-vissimButton">
                                                            View Similar </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="SearchResultDSM-metadataBottomWrapper">
                                                <div
                                                    class="SearchResultDSM-subscriptionText js-mosaicItemMembershipText">
                                                    Available in Subscription </div>
                                                <div class="SearchResultDSM-actionIconsWrapper">
                                                    <div role="button"
                                                        data-qa="footage_vlp_popular_items_preview_download_icon-"
                                                        aria-label="Download preview"
                                                        class="SearchResultDSM-actionIcon js-ignoreProductClicked u-relative js-downloadPreviewButton js-downloadPreviewButtonWithTooltip">
                                                        <i
                                                            class="SearchResultDSM-downloadIconCircle icon-download"></i>
                                                    </div>
                                                    <div data-qa="footage_vlp_popular_items_collection-add-"
                                                        data-item-id="109594799" aria-label="Add to collection"
                                                        role="button"
                                                        class="SearchResultDSM-actionIcon js-itemAddToCollection js-ignoreProductClicked">
                                                        <i
                                                            class="SearchResultDSM-addToCollectionIconCircle icon-heart"></i>
                                                    </div>
                                                    <div data-qa="footage_vlp_popular_items_cart-add-" role="button"
                                                        aria-label="Add to cart"
                                                        class="SearchResultDSM-actionIcon js-itemAddToCart js-ignoreProductClicked">
                                                        <i
                                                            class="SearchResultDSM-addToCartIconCircle icon-add-to-cart"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>

                    </div>
                @endforeach

            </div>
            {{-- <div class="PopularItems-btnWrapper">
                <a data-qa="footage_vlp_popular_view_more" href="https://www.pond5.com/search?kw=&media=footage"
                    class="Button Button--secondary Button--round Button--small">Explore All Footage</a>
            </div> --}}
        </div>
    </section>
@endforeach
