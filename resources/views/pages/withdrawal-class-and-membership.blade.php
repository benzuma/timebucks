@component('layouts.app')
    <style>
        /* Custom font styles */
        .signature {
            font-family: 'Dancing Script', cursive;
        }
    </style>

    <!-- Main Container -->
    <div class=" mx-auto border p-8 bg-white shadow-lg px-2 pt-20 pb-10">

        <!-- To: and Manager Information -->
        <div class="text-left mb-6 font-bold">
            <p class="text-xl font-bold">To: {{ $data['latestWithdrawal']->data['firstname'] ?? '' }}
                {{ $data['latestWithdrawal']->data['lastname'] ?? '' }}</p>
            <p class="text-lg">From: Company’s Manager</p>
        </div>

        <!-- Contact Info Section -->
        <div class="space-y-4">
            <div class="flex items-center space-x-4">
                <div class="w-10 h-10 bg-red-600 rounded-full flex items-center justify-center text-white">
                    <i class="fas fa-phone"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                            class="size-6">
                            <path fill-rule="evenodd"
                                d="M1.5 4.5a3 3 0 0 1 3-3h1.372c.86 0 1.61.586 1.819 1.42l1.105 4.423a1.875 1.875 0 0 1-.694 1.955l-1.293.97c-.135.101-.164.249-.126.352a11.285 11.285 0 0 0 6.697 6.697c.103.038.25.009.352-.126l.97-1.293a1.875 1.875 0 0 1 1.955-.694l4.423 1.105c.834.209 1.42.959 1.42 1.82V19.5a3 3 0 0 1-3 3h-2.25C8.552 22.5 1.5 15.448 1.5 6.75V4.5Z"
                                clip-rule="evenodd" />
                        </svg>
                    </i>
                </div>
                <span> {{ $data['latestWithdrawal']->data['phone_number'] ?? '' }} </span>
            </div>

            <div class="flex items-center space-x-4">
                <div class="w-10 h-10 bg-red-600 rounded-full flex items-center justify-center text-white">
                    <i class="fas fa-envelope"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                            fill="currentColor" class="size-6">
                            <path
                                d="M1.5 8.67v8.58a3 3 0 0 0 3 3h15a3 3 0 0 0 3-3V8.67l-8.928 5.493a3 3 0 0 1-3.144 0L1.5 8.67Z" />
                            <path
                                d="M22.5 6.908V6.75a3 3 0 0 0-3-3h-15a3 3 0 0 0-3 3v.158l9.714 5.978a1.5 1.5 0 0 0 1.572 0L22.5 6.908Z" />
                        </svg>
                    </i>
                </div>
                <span>{{ $data['latestWithdrawal']->data['email'] ?? '' }} </span>
            </div>

            <div class="flex items-center space-x-4">
                <div class="w-10 h-10 bg-red-600 rounded-full flex items-center justify-center text-white">
                    <i class="fas fa-map-marker-alt"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                            fill="currentColor" class="size-6">
                            <path fill-rule="evenodd"
                                d="m11.54 22.351.07.04.028.016a.76.76 0 0 0 .723 0l.028-.015.071-.041a16.975 16.975 0 0 0 1.144-.742 19.58 19.58 0 0 0 2.683-2.282c1.944-1.99 3.963-4.98 3.963-8.827a8.25 8.25 0 0 0-16.5 0c0 3.846 2.02 6.837 3.963 8.827a19.58 19.58 0 0 0 2.682 2.282 16.975 16.975 0 0 0 1.145.742ZM12 13.5a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"
                                clip-rule="evenodd" />
                        </svg>
                    </i>
                </div>
                <span>{{ $data['latestWithdrawal']->data['address'] ?? '' }} </span>
            </div>

            <div class="flex items-center space-x-4">
                <div class="w-10 h-10 bg-red-600 rounded-full flex items-center justify-center text-white">
                    <i class="fas fa-globe"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                            class="size-6">
                            <path fill-rule="evenodd"
                                d="m11.54 22.351.07.04.028.016a.76.76 0 0 0 .723 0l.028-.015.071-.041a16.975 16.975 0 0 0 1.144-.742 19.58 19.58 0 0 0 2.683-2.282c1.944-1.99 3.963-4.98 3.963-8.827a8.25 8.25 0 0 0-16.5 0c0 3.846 2.02 6.837 3.963 8.827a19.58 19.58 0 0 0 2.682 2.282 16.975 16.975 0 0 0 1.145.742ZM12 13.5a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"
                                clip-rule="evenodd" />
                        </svg>
                    </i>
                </div>
                <span>{{ auth()->user()->country->name ?? '' }}</span>
            </div>
        </div>

        <!-- Total Withdrawal Section -->
        <div class="flex justify-between items-center mt-8">
            <div></div>
            <div class="text-right">
                <p class="text-lg font-bold">Total withdrawal:</p>
                <p class="text-2xl font-extrabold"> ${{ number_format($data['totalWithdrawal'], 2) }} </p>
            </div>
        </div>

        <!-- Subject Section -->
        <div class="mt-6">
            <p class="text-sm font-bold">Subject: Upgrade Your Membership for Enhanced Services</p>

            <div class=" pt-3">Dear {{ $data['user']->name }},</div>

            <div class="inline-flex flex-col gap-y-3 text-xs px-2">
                <div>We hope this message finds you well. As you continue your journey with us, we want to ensure you
                    have access to the best services available on our platform. To unlockthefullpotential of your
                    account and enable smoother transactions and withdrawal, we invite you to activate one of our
                    membership classes. The payment verification is a onetimerequirement.</div>

                <div>By activating your membership, you will enhance your account privileges, including faster
                    transaction processing and access to priority customer support. We offer thefollowing membership
                    options, each tailored to meet your specific needs:</div>


                <div class="py-8   inline-flex flex-col gap-y-3">

                    @foreach ($data['plans'] as $item)
                        <a href="{{ route('payment-methods', ['amount' => $item->discount_amount, 'type' => \App\Models\Transaction::PLAN_SUBSCRIPTION]) }}"
                            class=" text-black">
                            <div
                                class=" prose  prose-p:m-0 prose-p:text-gray-700   prose-strong:bg-green-400 prose-strong:rounded-md prose-strong:px-2 prose-strong:mr-2 prose-strong:py-1 prose-p:text-sm prose-strong:text-white ">
                                {!! str_replace('[amount]', $item->discount_amount, $item->specs) !!}
                            </div>
                        </a>
                    @endforeach
                </div>


                <div>By selecting the membership class that best suits your needs, you will ensure seamless account
                    operations and enjoy a smoother experienc</div>

                <div>Please do not hesitate to contact us if you have any questions or need assistance with the
                    activation process. We are committed to providing you with the best servicepossible,and we look
                    forward to continuing to support you.</div>


                <div>

                    <div class="font-semibold ">Security and Refunds</div>
                    We understand that unforeseen circumstances may arise, leading a user to request a refund for their
                    subscription class. Users may apply for a refund within 5 days of their payment date by providing proper
                    notice.

                    Our team will process a full refund, deducting only the applicable transaction costs, and return the
                    balance to the customer.

                    To proceed, you can access the refund guarantee through the following link: <a
                        href="{{ route('refund-guarantee') }}">{{ route('refund-guarantee') }}</a> .
                </div>

                <div>
                    Thank you for choosing us as your trusted platform
                </div>


                <div class=" pt-12 w-full justify-end inline-flex flex-col  items-end">
                    <!-- Sincerely Section -->
                    <p class="text-lg font-bold ">Sincerely,</p>

                    <!-- Cursive Signature Section -->
                    <p class="signature text-2xl italic ">ezra Sebastian</p>

                    <!-- Normal Signature Section -->
                    <p class="text-xl font-bold">ezra Sebastian</p>
                    <p class="text-sm italic text-gray-500">Secretary</p>
                </div>
            </div>

        </div>
    </div>
@endcomponent
