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
                                            <div class=" font-semibold text-gray-500 first-letter:uppercase"
                                                x-text="comment.name">
                                            </div>
                                            <div class=" text-sm text-gray-600" x-text="comment.date">
                                            </div>
                                        </div>
                                        <div class="text-xs text-gray-800" x-text="comment.content">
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
