@component('layouts.app')
    <div class="pt-20 pb-10  space-y-10 text-gray-300">
        <div class=" text-2xl font-bold text-center pt-8">Select your most appropriate payment method</div>

        <div class=" space-y-2">

            <a href="{{ route('crypto-payments', ['amount' => $data['amount'], 'type' => $data['type']]) }}"
                class="  inline-flex w-full text-white   hover:text-white items-center py-4 px-3 gap-x-10  bg-[#af6ba1]">
                <div class=" text-xl font-semibold first:">CRYPTO CURRENCY</div>
                <div class="  space-y-2">
                    <div>This refers to electronic online currencies
                        supported by various electronic wallets, such
                        as Binance, OKX, Trust Wallet, and others.</div>
                    <div>Examples of these currencies include USDT,
                        Ethereum(ETH), and Bitcoin(BTC).</div>
                </div>

            </a>


            <a href="{{ route('fiat-payment-methods', ['amount' => $data['amount'], 'type' => $data['type']]) }}"
                class="  inline-flex w-full text-white   hover:text-white gap-x-10 items-center py-4 px-3  bg-[#e9a080]">
                <div class=" text-xl font-s`emibold ">FIAT CURRENCY</div>
                <div class="  space-y-2">
                    <div>You can use your fiat currency for
                        payments, which includes currencies like
                        USD, EUR, and {{ auth()->user()->country->currency ?? 'GBP' }}.</div>
                    <div>

                        Accepted payment methods include credit
                        cards, GooglePay, ApplePay, andmore.
                        This flexibility allows you to easily
                        complete transactions using the currency
                        and method that work best for you.

                    </div>
                </div>
            </a>

            <a href="{{ config('app.telegram-care') }}"
                class="  inline-flex w-full text-white hover:text-white gap-x-10 items-center py-4 px-3  bg-sky-600 ">
                <div class=" text-xl font-s`emibold ">PAYMENT AGENT</div>
                <div class="  space-y-2">
                    <div>Pay through a merchant. The merchant accept the most local methods like bank transfers.</div>
                    <div>
                        {{-- Pay through a merchant. The merchant accept the most local methods like bank transfers. --}}
                    </div>
                </div>
            </a>
        </div>

        <div class=" text-center px-4  text-gray-300">When choosing a payment method for withdrawal son THECIRCLE, select
            one that is
            accessible and easy for you to use. All approved methods have been tested for successful
            transactions, and by choosing a method, you agree to its terms. If you face any issues, our
            support team is available via live chat to assist you.</div>
    </div>
@endcomponent
