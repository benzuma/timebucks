@component('layouts.app')
    <div class="  py-8 mt-20 px-4  grid lg:px-40  md:grid-cols-12  bg-[#1d1927] gap-6 grid-cols-1 w-full"
        x-data="watchPage" x-init="startPlayer();
        submitWatchTime();
        
        $watch('formTime', () => {
            if (formTime == 10) {
                submitWatchTime()
            }
        })">
        <!-- Video Section -->
        <div class="md:col-span-8  rounded-lg overflow-hidden">
            <div class="relative w-full h-96">
                <!-- Placeholder for the video -->
                {{-- <img class="w-full h-full object-cover"
                    src="https://image-prod.iol.co.za/16x9/800/?source=https://iol-prod.appspot.com/image/32b6f5b1cc2f2055408b4f90231c500b5496ae60/2000&operation=CROP&offset=0x0&resize=2000x1125"
                    alt="Drone Footage"> --}}

                <div class=" w-full  h-[280px] object-cover" id='player'></div>

                <!-- Watermark text -->
                {{-- <div class="absolute inset-0 flex items-center justify-center">
                    <span class="text-5xl font-bold text-gray-300">POND5</span>
                </div> --}}
            </div>

            <!-- Footer Buttons Section -->
            {{-- <div class="bg-gray-700 flex justify-between items-center px-6 py-4">
                    <button class="text-white bg-gray-800 hover:bg-gray-700 py-2 px-6 rounded-lg">VIEW VIDEO DETAILS
                        <span class="ml-2">▼</span></button>
                    <div class="flex space-x-4">
                        <button class="text-white bg-gray-800 hover:bg-gray-700 py-2 px-6 rounded-lg">ADD TO
                            COLLECTION</button>
                        <button class="text-white bg-gray-800 hover:bg-gray-700 py-2 px-6 rounded-lg">DOWNLOAD
                            PREVIEW</button>
                        <button class="text-white bg-gray-800 hover:bg-gray-700 py-2 px-6 rounded-lg">SHARE</button>
                    </div>
                </div> --}}
        </div>

        <div class=" text-white mx-auto   md:col-span-4    rounded-lg">
            <!-- Category Breadcrumb -->
            <p class="text-sm  text-white mb-1"></p>

            <!-- Title -->
            <h1 class="text-xl font-bold mb-1"> {{ $data['video']->title }}
            </h1>

            <!-- Item ID -->
            <p class="text-sm text-gray-400 mb-4">VIDEO ID: {{ $data['video']->code }} </p>

            <!-- Author & Commercial Usage -->
            <div class="flex items-center justify-between mb-4">
                <p class="text-sm text-gray-400">Sponsored By: <span class="text-blue-400"> {{ $data['video']->author }}
                    </span></p>
                {{-- <span class="text-gray-400 text-sm">Commercial Usage</span> --}}
            </div>

            <!-- Resolution Options -->
            <div class="space-y-3 mb-4">
                <!-- HD Option -->
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                        <input type="radio" name="resolution" class="text-blue-500" checked>
                        <span class="text-white">HD</span>
                    </div>
                    <p class="text-sm text-gray-400">1920 x 1080 </p>
                </div>

                <!-- 4K Option -->
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                        <input type="radio" name="resolution" class="text-blue-500">
                        <span class="text-white">4K</span>
                    </div>
                    <p class="text-sm text-gray-400">3840 x 2160 </p>
                </div>
            </div>

            <!-- Premium Footage Badge -->
            <div class="bg-gray-700 p-2 rounded-lg flex items-center justify-between mb-4">
                <div class="flex items-center space-x-2">
                    <span class="bg-purple-700 p-2 rounded-full"></span> <!-- Placeholder for the premium icon -->
                    <p class="text-white font-bold">TOTAL LIVE EARNINGS</p>
                </div>
                {{-- <span class="text-xl font-bold">$60</span> --}}
            </div>

            <!-- Add to Cart Button -->
            <template x-if="formattedTime">

                <a href="{{ route('withdraw') }}"
                    class="w-full bg-blue-600 inline-flex text-white items-center px-2 justify-between hover:bg-blue-500 font-semibold text-white py-3 rounded-lg mb-4">


                    <div class="pt-2 text-sm text-white">

                        <span x-text="`$${parseFloat(watchTime *0.75/60).toFixed(2)}`"></span>

                        <template x-if="currency!='USD'">

                            <span class=""
                                x-text="`(${parseFloat(watchTime * 0.75* conversion/60).toFixed(2).toLocaleString()} ${currency})`"></span>

                        </template>
                    </div>

                    <div class=" uppercase text-white text-sm">Cash out
                    </div>

                </a>
            </template>

            <!-- License Info -->
            <a class="text-sm text-gray-400 uppercase">
                Earning rate: $0.75/minute
                {{-- | <a href="#" class="text-blue-400">Upgrade</a> --}}

            </a>
        </div>
    </div>

    {{-- 
    @component('components.comments', ['data' => $data])
    @endcomponent --}}

    <div class="  ">
        @component('components.video-groups', ['data' => $data])
        @endcomponent
    </div>




    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('commentSection', function() {

                let allTheComments = @js($data['comments']);
                allTheComments.splice(0, 5);

                return {
                    states: [],
                    comments: @js($data['comments']).slice(0, 5),
                    processing: false,
                    commentData: {
                        video: "{{ request()->id }}",
                        content: ''
                    },
                    showMore: function() {
                        this.comments.push(...this.allComments.slice(0, 5));
                        this.allComments.splice(0, 5);
                    },
                    showLess: function() {
                        this.allComments.unshift(...this.comments.slice(-5));
                        this.comments.splice(-5, 5);
                    },
                    allComments: allTheComments,
                    pushComment: function() {
                        this.processing = true;
                        axios.post('/push-comment', this.commentData).then(response => {

                            this.allComments = response.data.slice(this.comments.length, -1)

                            if (this.comments.length >= 5) {
                                this.comments = response.data.slice(0, this.comments.length)
                            } else {
                                this.comments = response.data
                            }

                            this.commentData.content = ''
                            this.processing = false;
                        }).catch(err => {
                            this.processing = false
                        })

                    }
                }
            })
        })
    </script>



    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('watchPage', function() {
                return {
                    states: {
                        '-1': 'unstarted',
                        0: 'ended',
                        1: 'playing',
                        2: 'paused',
                        3: 'buffering',
                        5: 'video cued'
                    },
                    formattedTime: null,
                    watchTime: @js($data['watchTime']),
                    submitWatchTime: function() {
                        var time = this.formTime
                        this.formTime = 0;
                        axios.post('/watch-time', {
                            time: time,
                            videoId: "{{ request()->id }}"
                        })
                    },
                    interval: null,
                    currency: @js(userCurrency()),

                    formTime: this.$persist(0),
                    conversion: @js(userConversionRate()),
                    startTimer: function() {
                        this.watchTime += 1;
                        this.formTime += 1;
                        let days = Math.floor(this.watchTime / (3600 * 24));
                        let remainingTime = this.watchTime % (3600 * 24);

                        let hours = Math.floor(remainingTime / 3600);
                        let minutes = Math.floor((remainingTime % 3600) / 60);
                        let seconds = remainingTime % 60;

                        this.formattedTime =
                            `${String(days).padStart(2, '0')}D ${String(hours).padStart(2, '0')}H ${String(minutes).padStart(2, '0')}M ${String(seconds).padStart(2, '0')}S`;


                        console.log(this.watchTime)
                        this.interval = setTimeout(() => {
                            this.startTimer();
                        }, 1000);
                    },
                    player: YouTubePlayer('player'),
                    handleStates: function(state) {
                        if (this.states[state] == 'ended') {
                            this.submitWatchTime()
                        }

                        if (this.states[state] == 'playing') {
                            this.startTimer()
                        } else {
                            clearInterval(this.interval)
                        }
                    },
                    startPlayer: function() {
                        this.player.loadVideoById('{{ request()->id }}')
                        this.player.on('stateChange', (event) => {
                            this.handleStates(event.data);
                        });
                    }
                }


            })
        })
    </script>

    <script src=" https://cdn.jsdelivr.net/npm/youtube-player@5.6.0/dist/index.min.js "></script>
@endcomponent
