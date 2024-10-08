@component('layouts.dash')
    <div class=" p-2">
        <div class="font-semibold uppercase underline underline-offset-1">
            GET INSTANT RESPONSE WHEN YOU PURCHASE THIS SERVICE
        </div>
        <div class="  bg-cover w-full rounded-sm  text-rose-900  p-4   h-96 inline-flex flex-col  justify-around	"
            style="background-image: url('{{ asset('asian-customer-support.jpg') }}');">
            {{-- 

            <div class=" uppercase  font-bold text-3xl ">GET INSTANT RESPONSE WHEN YOU PURCHASE THIS SERVICE</div>


            <div class=" uppercase font-semibold  text-4xl font-mono  ">Customer service</div> --}}
        </div>



        <div class="font-semibold pl-2 text-lg pt-4 ">Benefits</div>
        <ul class="inline-flex flex-col gap-y-2 list-disc  list-outside">
            <li>Instant response within 30 minutes to any question about
                our services.</li>

            <li>Advise on some special requests and issues that you may have.</li>

            <li>Active listening and strong phone contact managing
                abilities.</li>

            <li>Customer service focus and the capacity to adapt to and
                respond to a variety of personalities.</li>

            <li>Communication and presenting skills are exceptional.</li>
        </ul>


        <div class="pb-12 pt-8">
            <a href="/payment/methods/1/30/{{ App\Models\Transaction::IMMEDIATE_CUSTOMER_SUPPORT }}?allowedMethods=crypto">

                <div class="iq-button mx-auto  w-fit ">
                    <button href="#" type="submit" class="btn text-uppercase position-relative">
                        <span class="button-text">Proceed to get immediate customer support</span>
                    </button>
                </div>
            </a>

        </div>

    </div>
@endcomponent
