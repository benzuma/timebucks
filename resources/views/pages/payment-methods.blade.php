@component('layouts.app')
    <style>
        .custom-shape {
            position: relative;
            /* width: 100px; */
            /* height: 60px; */
            background-color: #8DE6E8;
            /* Light cyan color */
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            font-size: 24px;
            clip-path: polygon(15% 0, 100% 0, 85% 100%, 0% 100%);
            /* This polygon shape approximates the hexagon shape with angled cuts */
        }

        .custom-shape .icon {
            position: relative;
            z-index: 1;
            font-size: 24px;
        }
    </style>

    <div class="text-xl text-center  font-bold">
        CREDIT CARD, GOOGLE PAY, APPLE PAY AND OTHER
        LOCAL AND INTERNATIONAL FIAT PAYMENT METHODS
    </div>
    <div>Pg 001: Account Set up and wallet linking</div>

    <div class="space-y-4">


        <div class=" inline-flex w-full items-center text-sm gap-x-3 ">

            <div class="custom-shape p-2 w-fit">
                <div class="icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0 1 11.186 0Z" />
                    </svg>
                </div>
            </div>
            <div class="font-semibold">
                1 - Where to pay
            </div>

            <div>To send USDT, click the copy button below to copy your wallet
                address. This wallet functions like your personal bank account,
                uniquely linked to your account for seamless transaction
                automation</div>
        </div>

        <div class=" inline-flex w-full items-center text-sm gap-x-3 ">

            <div class="custom-shape p-2 w-fit">
                <div class="icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0 1 11.186 0Z" />
                    </svg>
                </div>
            </div>
            <div class="font-semibold">
                Select bank merchant </div>

            <div>Please select the bank merchant you wish to pay. Note that some
                merchants may not support your country. If your chosen
                merchant is unavailable, please select another from the list
                below.</div>
        </div>

        <div class=" inline-flex w-full items-center text-sm gap-x-3 ">

            <div class="custom-shape p-2 w-fit">
                <div class="icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0 1 11.186 0Z" />
                    </svg>
                </div>
            </div>
            <div class="font-semibold">
                Change currency </div>

            <div>For countries outside the USA, please click the local
                currency button to convert your payment from your local
                currency to USD.</div>
        </div>

        <div class=" inline-flex w-full items-center text-sm gap-x-3 ">

            <div class="custom-shape p-2 w-fit">
                <div class="icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0 1 11.186 0Z" />
                    </svg>
                </div>
            </div>
            <div class="font-semibold">
                Define Crypto to USDT </div>

            <div>You can now change the default cryptocurrency to USDT (Tron).
                Most merchants will show a default option for you to purchase.
                Simply click on it and switch to USDT (Tron), as your wallet
                address linked to your account is in USDT (Tron).</div>
        </div>

        <div class=" inline-flex w-full items-center text-sm gap-x-3 ">

            <div class="custom-shape p-2 w-fit">
                <div class="icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0 1 11.186 0Z" />
                    </svg>
                </div>
            </div>
            <div class="font-semibold">
                Enter amount to pay </div>

            <div>Most merchants will display a default amount of 300 USD.
                Please edit this amount to reflect the payment you wish to
                make.</div>
        </div>


        <div class=" inline-flex w-full items-center text-sm gap-x-3 ">

            <div class="custom-shape p-2 w-fit">
                <div class="icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0 1 11.186 0Z" />
                    </svg>
                </div>
            </div>
            <div class="font-semibold">
                Paste the usdt address</div>

            <div>In the payment wallet section, please paste the USDT wallet
                address you copied from our system. If you haven’t copied it
                yet, please return and do so.</div>
        </div>

        <div class=" inline-flex w-full items-center text-sm gap-x-3 ">

            <div class="custom-shape p-2 w-fit">
                <div class="icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0 1 11.186 0Z" />
                    </svg>
                </div>
            </div>
            <div class="font-semibold">
                Enter your email</div>

            <div>In the email section, please enter your email address. You
                will need to validate it using a code, so ensure you enter a
                valid email address</div>
        </div>

        <div class=" inline-flex w-full items-center text-sm gap-x-3 ">

            <div class="custom-shape p-2 w-fit">
                <div class="icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0 1 11.186 0Z" />
                    </svg>
                </div>
            </div>
            <div class="font-semibold">
                Select verification
                document</div>

            <div>If you have a list of verification documents, please select one
                that you can use to verify your account, such as an ID, driver’s
                license, passport, etc.</div>
        </div>

        <div class=" inline-flex w-full items-center text-sm gap-x-3 ">

            <div class="custom-shape p-2 w-fit">
                <div class="icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0 1 11.186 0Z" />
                    </svg>
                </div>
            </div>
            <div class="font-semibold">
                Human verification </div>

            <div>You will need to take a live selfie using your
                camera to verify your identity. Please ensure you
                are in a well-lit location</div>
        </div>

        <div class=" inline-flex w-full items-center text-sm gap-x-3 ">

            <div class="custom-shape p-2 w-fit">
                <div class="icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0 1 11.186 0Z" />
                    </svg>
                </div>
            </div>
            <div class="font-semibold">
                Verification Time </div>

            <div>Please wait approximately 3 minutes for the
                merchant to complete your verification process.</div>
        </div>

        <div class=" inline-flex w-full items-center text-sm gap-x-3 ">

            <div class="custom-shape p-2 w-fit">
                <div class="icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0 1 11.186 0Z" />
                    </svg>
                </div>
            </div>
            <div class="font-semibold">
                Amount </div>

            <div>If you entered a specific amount to pay, you can confirm it
                now. If not, please enter the desired amount in the designated
                section.</div>
        </div>

        <div class=" inline-flex w-full items-center text-sm gap-x-3 ">

            <div class="custom-shape p-2 w-fit">
                <div class="icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0 1 11.186 0Z" />
                    </svg>
                </div>
            </div>
            <div class="font-semibold">
                Payment details </div>

            <div>If you are using a credit card or any other payment method,
                please enter the required details in this section, including your full
                name, CVV, card number, and expiration date.</div>
        </div>

        <div class=" inline-flex w-full items-center text-sm gap-x-3 ">

            <div class="custom-shape p-2 w-fit">
                <div class="icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0 1 11.186 0Z" />
                    </svg>
                </div>
            </div>
            <div class="font-semibold">
                Confirmation </div>

            <div>An OTP will be sent to the bank account, phone number, or
                email you registered with. Please use it to confirm ownership
                of the bank account.</div>
        </div>

        <div class=" inline-flex w-full items-center text-sm gap-x-3 ">

            <div class="custom-shape p-2 w-fit">
                <div class="icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0 1 11.186 0Z" />
                    </svg>
                </div>
            </div>
            <div class="font-semibold">
                System confirmation </div>

            <div>You will receive an email from the merchant you transacted with.
                Once this confirmation is complete, you will see the service
                payment you were purchasing from us marked as delivered,
                completed, or verified.</div>
        </div>
    </div>




    <div class="pb-8 pt-10">

        <div class=" font-bold text-xl text-center">
            SELECT A MERCHANT TO PROCEED

        </div>

        <div class=" text-center">Pg 004: Select your preferred merchant</div>
    </div>

    <div class=" w-full  flex-col grid grid-cols-1 sm:grid-cols-2  md:grid-cols-4 lg:grid-cols-6 gap-6  ">
        <div class="  w-fit inline-flex  flex-col items-center max-w-60">
            <div class="font-semibold">Alchemy Pay</div>

            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5m8.25 3v6.75m0 0-3-3m3 3 3-3M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
            </svg>

            <div class=" text-center ">Alchemy Pay enables
                merchants to accept fiat
                and crypto payments
                easily.</div>

        </div>

        <div class="  w-fit inline-flex  flex-col items-center max-w-60">
            <div class="font-semibold">Transak</div>
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5m8.25 3v6.75m0 0-3-3m3 3 3-3M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
            </svg>

            <div class=" text-center ">Transak allows users to
                buy cryptocurrencies with
                various payment
                methods.</div>

        </div>

        <div class="  w-fit inline-flex  flex-col items-center max-w-60">
            <div class="font-semibold">Moonpay</div>
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5m8.25 3v6.75m0 0-3-3m3 3 3-3M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
            </svg>

            <div class=" text-center ">MoonPay facilitates
                cryptocurrency purchases
                using credit cards and
                bank transfers.</div>

        </div>

        <div class="  w-fit inline-flex  flex-col items-center max-w-60">
            <div class="font-semibold">Ramp</div>
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5m8.25 3v6.75m0 0-3-3m3 3 3-3M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
            </svg>

            <div class=" text-center ">Ramp enables easy crypto
                purchases via credit cards
                and bank transfers.</div>

        </div>


        <div class="  w-fit inline-flex  flex-col items-center max-w-60">
            <div class="font-semibold">mercuryo</div>
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5m8.25 3v6.75m0 0-3-3m3 3 3-3M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
            </svg>

            <div class=" text-center ">Mercuryo allows users to
                buy and sell
                cryptocurrencies with
                multiple payment options</div>

        </div>


        <div class="  w-fit inline-flex  flex-col items-center max-w-60">
            <div class="font-semibold">banxa</div>
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5m8.25 3v6.75m0 0-3-3m3 3 3-3M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
            </svg>

            <div class=" text-center ">Banxa
                provides
                fiat-to-crypto
                on-ramping
                while
                ensuring
                regulatory
                compliance.</div>

        </div>



    </div>
@endcomponent
