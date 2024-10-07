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
            <p class="text-xl font-bold">To: full name</p>
            <p class="text-lg">Company’s Manager</p>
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
                <span>Phone number of the user</span>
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
                <span>user email</span>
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
                <span>Address of the users written</span>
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
                <span>Country of the user</span>
            </div>
        </div>

        <!-- Total Withdrawal Section -->
        <div class="flex justify-between items-center mt-8">
            <div></div>
            <div class="text-right">
                <p class="text-lg font-bold">Total withdrawal:</p>
                <p class="text-2xl font-extrabold">20,000</p>
            </div>
        </div>

        <!-- Subject Section -->
        <div class="mt-6">
            <p class="text-sm font-bold">Subject: Upgrade Your Membership for Enhanced Services</p>

            <div class=" pt-3">Dear [Customer's Name],</div>

            <div class="inline-flex flex-col gap-y-3 text-xs">
                <div>We hope this message finds you well. As you continue your journey with us, we want to ensure you
                    have access to the best services available on our platform. To unlockthefullpotential of your
                    account and enable smoother transactions and withdrawal, we invite you to activate one of our
                    membership classes. The payment verification is a onetimerequirement.</div>

                <div>By activating your membership, you will enhance your account privileges, including faster
                    transaction processing and access to priority customer support. We offer thefollowing membership
                    options, each tailored to meet your specific needs:</div>

                <div>

                    <span class="font-bold text-sm">

                        Class A: With a one-time activation fee of $50,
                    </span>
                    you can withdraw up to $1,000 per month. Your
                    withdrawals will be processed within 24 hours, and you will have accesstoourstandard customer
                    support.
                </div>

                <div>
                    <span class="font-bold text-sm">
                        Class B: For a fee of $150,
                    </span>
                    this class allows withdrawals up to $5,000 monthly, with 24-hour
                    priority processing. You will also gain access to our live chat support for fasterassistance
                </div>

                <div>
                    <span class="font-bold text-sm">
                        Class C: Available for $250,
                    </span>
                    this premium membership offers withdrawals up to $10,000 monthly with
                    12-hour expedited processing and a dedicated customer supportspecialist for personalized help.
                </div>

                <div>
                    <span class="font-bold text-sm">
                        Class D: At $450,
                    </span>
                    this VIP membership provides instant transaction processing, unlimited withdrawal
                    access, and a personal account manager. As a VIP member, youwill alsohave early access to new
                    features and exclusive services.
                </div>

                <div>By selecting the membership class that best suits your needs, you will ensure seamless account
                    operations and enjoy a smoother experienc</div>

                <div>Please do not hesitate to contact us if you have any questions or need assistance with the
                    activation process. We are committed to providing you with the best servicepossible,and we look
                    forward to continuing to support you.</div>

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
