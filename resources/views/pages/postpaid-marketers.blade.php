<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=\, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class=" text-sm px-2 py-5" x-data="{ showConfirmation: false }">
    <div class="font-semibold text-base pb-4">Borrow marketing services with {{ $data['plan']->name }} and withdraw your
        earnings.</div>
    <h1 class=" font-bold mb-4">Postpaid service</h1>

    <div class=" pb-3">
        <div>Need help promoting your referral link <a
                href="{{ auth()->user()->referral->link }}">{{ auth()->user()->referral->link }}</a> but short on
            funds? Hire {{ $data['plan']->name }} now and pay later after your invites are successfully
            added to your account.</div>
        <div>The entire job will be completed within 48 hours. To verify your invites,
            simply visit the Friends page. Once the invites start engaging with content,
            you'll meet the requirements for withdrawal.</div>

        <div>By proceeding with this service, you agree to pay {{ number_format($data['plan']->postpaid_amount) }} USD
            after
            receiving
            your invites and withdrawing successfully. It's a quick and effective way to
            grow your account and unlock more opportunities!</div>
    </div>


    <div class="flex  w-full">

        <div class="space-y-3 inline-flex flex-col w-full">
            @foreach (explode(',', $data['plan']->specs) as $key => $item)
                <div class="inline-flex items-center gap-x-2">
                    <div
                        class="bg-pink-400 h-10  rounded-full text-white font-semibold text-center inline-flex items-center justify-center w-10">
                        {{ $key + 1 }} </div>
                    <div> {{ $item }} </div>
                </div>
            @endforeach

            <div class=" text-pink-400">VERIFIED</div>


            <button @click="showConfirmation=true" type="button"
                class="bg-pink-500 font-seemibold w-fit   text-white px-2 py-1 rounded-md">CLICK TO
                HIRE
                {{ strtoupper($data['plan']->name) }}
                AND PAY {{ number_format($data['plan']->postpaid_amount) }}USD LATER</button>

            <form action="{{ route('submit-postpaid-marketer') }}" method="post">
                @csrf
                <input type="hidden" name="id" value="{{ $data['plan']->id }}">
                <div x-show="showConfirmation" x-transition.duration.500ms
                    class=" bg-green-300 w-full rounded-md p-2 border  border-green-700">

                    <div>
                        Are you sure that you want to hire a marketer and pay
                        {{ number_format($data['plan']->postpaid_amount) }}USD later after you have submitted
                        withdrawal but before your withdrawal is successfully processed?
                    </div>







                    <div>Remember, when you choose this service, you cannot cancel.</div>
                    <div class="  flex pt-3 justify-end gap-x-2">
                        <button type="button" @click="showConfirmation=!showConfirmation"
                            class="bg-red-500 px-2 py-1 rounded-md text-white font-semibold uppercase">Reject</button>
                        <button type="submit"
                            class="bg-blue-500 px-2 py-1 rounded-md text-white font-semibold uppercase">PROCEED</button>
                    </div>
                </div>
            </form>


            @session('success')
                <div class=" bg-blue-500  p-2 rounded-md text-white">
                    You have successfully hired a marketer for a fee of
                    ${{ number_format($data['plan']->postpaid_amount) }} USD.
                    The
                    task will be completed within 48 hours
                    from now. Please monitor your referral section to confirm when the job has been completed. Upon
                    completion, you may withdraw your profits and make the
                    ${{ number_format($data['plan']->postpaid_amount) }} USD
                    payment after you have withdrawn.
                </div>
            @endsession


            @session('failed')
                <div class="  bg-red-500  p-2 rounded-md text-white">

                    Failed, you already have a pending marketing request, please wait for your request to be processed.
                </div>
            @endsession


            @session('hasReferrals')
                <div class="  bg-red-500  p-2 rounded-md text-white">

                    Failed, you already have a pending marketing request, please wait for your request to be processed..
                </div>
            @endsession



            <div class=" ">
                <div class="font-semibold">Testimonials</div>
                @component('components.comments', ['data' => $data])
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
                                plan: "{{ request()->id }}",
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
                                axios.post('/push-postpaid-referral-comment', this.commentData).then(
                                    response => {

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






        </div>



        {{-- <img src="{{ asset('amelia.png') }}" alt=""> --}}

    </div>

</body>

</html>
