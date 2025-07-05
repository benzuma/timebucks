@component('layouts.app')
    <div class="  py-8 mt-20 px-4  grid lg:px-40  md:grid-cols-12 gap-6  bg-[#1d1927]  grid-cols-1 w-full"
        x-data="watchPage" x-init="startPlayer();
        submitWatchTime();
        
        $watch('formTime', () => {
            if (formTime == 10) {
                submitWatchTime()
            }
        })">
        <!-- Video Section -->
        <div class="md:col-span-8  rounded-lg overflow-hidden">
            <div class="relative w-full h-fit md:h-96 ">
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
                    class="w-full bg-blue-600 inline-flex  items-center px-2 justify-between hover:bg-blue-500 font-semibold text-white py-3 rounded-lg mb-4">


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


    <section class="recommended-block pt-10" x-data="commentSection">
        <div class="container-fluid">
            <section class="overflow-hidden">
                <div class="px-2 text-gray-300">
                    <div class="inline-flex justify-end w-full pb-4">
                        <div> {{ $data['comments']->count() }} Comments</div>
                    </div>
                    {{-- <hr class=" border-white border  w-full"> --}}

                    <div class="space-y-1 pb-3">

                        <div class=" inline-flex gap-x-2 w-full ">
                            <div class="  ">
                                <img src="https://ui-avatars.com/api/?color=ff0000&bold=true&name={{ str_replace(' ', '+', auth()->user()->name) }}&uppercase=true&background=363636&color=f3f4f6"
                                    class="  w-12 rounded-full " alt="">
                            </div>
                            <input x-model="commentData['content']" @keydown.enter="pushComment()"
                                placeholder="Public comment now"
                                class=" w-full bg-transparent  focus:ring-0    border-t-0 border-r-0 border-l-0"
                                name="" id="" rows="1"></input>
                        </div>

                        <div class=" inline-flex justify-end w-full">
                            <button x-on:click="pushComment()" :disabled="processing"
                                class="bg-[#7d71f7] py-1 px-4 rounded-md font-semibold text-white inline-flex items-center space-x-2 ">


                                <svg x-show="processing" class="animate-spin  h-4 w-4 text-white"
                                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                        stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor"
                                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                    </path>
                                </svg>
                                <div class=" ">comment</div>
                            </button>
                        </div>
                    </div>

                    {{-- <div x-text="allComments.length"></div> --}}


                    <div class="relative overflow-y-scroll max-h-96">

                        <div class="inline-flex w-full flex-col gap-y-3">
                            <template x-for="comment,index in comments">
                                <div x-transition.duration.500ms>
                                    <div class=" inline-flex w-full gap-x-2">
                                        {{-- <div class="  ">
                                    <img :src="`https://ui-avatars.com/api/?color=ff0000&bold=true&name=${comment.user.name.replace(/ /g, '+')}&uppercase=true&background=363636&color=f3f4f6`"
                                        class="  w-12 rounded-full " alt="">
                                </div> --}}
                                        <div class="    w-full rounded-md p-2">
                                            <div class=" inline-flex items-center gap-x-2">
                                                <div class=" font-semibold text-gray-300 first-letter:uppercase"
                                                    x-text="comment.name">
                                                </div>
                                                <div class=" text-sm text-gray-200" x-text="comment.date">
                                                </div>
                                            </div>
                                            <div class="text-xs text-gray-100" x-text="comment.content">
                                                {{-- {{ $comment['content'] }} --}}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </template>
                            {{-- @endforeach --}}
                        </div>
                    </div>
                    <div class="inline-flex py-2  gap-x-2 justify-end w-full text-white">
                        <button @click="showMore()" x-show="allComments.length>0"
                            class=" text-xs font-semibold bg-[#7d71f7] px-2 py-1 rounded-full text-white">OPEN MORE</button>
                        <button x-show="comments.length>5" @click="showLess()"
                            class=" text-xs font-semibold bg-[#7d71f7] px-2 py-1 rounded-full">CONDENSE</button>
                    </div>

                </div>
            </section>
        </div>
    </section>


    <div class="  ">
        @component('components.video-groups', ['data' => $data])
        @endcomponent
    </div>




    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('commentSection', function() {

                let allTheComments = @js($data['comments']);
                allTheComments.splice(0, 3);

                return {
                    states: [],
                    comments: @js($data['comments']).slice(0, 3),
                    processing: false,
                    commentData: {
                        video: "{{ request()->id }}",
                        content: ''
                    },
                    showMore: function() {
                        this.comments.push(...this.allComments.slice(0, 3));
                        this.allComments.splice(0, 3);
                    },
                    showLess: function() {
                        this.allComments.unshift(...this.comments.slice(-3));
                        this.comments.splice(-3, 3);
                    },
                    allComments: allTheComments,
                    pushComment: function() {
                        this.processing = true;
                        axios.post('/push-comment', this.commentData).then(response => {

                            this.allComments = response.data.slice(this.comments.length, -1)

                            if (this.comments.length >= 3) {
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


                        // console.log(this.watchTime)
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
