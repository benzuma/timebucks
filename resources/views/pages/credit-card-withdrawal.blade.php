@component('layouts.app')
    <div class="inline-flex flex-col gap-y-4 w-full pt-24 pb-10 ">

        <div class="bg-yellow-600 text-white py-2 px-4">
            To withdraw money to this credit card, you need to complete the form
        </div>

        <div class="inline-flex px-2  justify-between w-full">
            <div class=" space-y-2">
                <div>Applicants / Account Holder's Full Name :</div>
                <input type="text">
            </div>

            <div class=" space-y-2">
                <div>

                    <div>applicant number:</div>
                </div>

                <div>

                    <div>Date:</div>
                </div>
            </div>
        </div>


        <div class="bg-yellow-600 text-white py-2 px-4">
            Personal details : (Only fill the blank spaces) :
        </div>

        <div class="grid grid-cols-2 px-2 justify-between w-full gap-x-3">
            <div>
                <div>Full Name</div>
                <input type="text" class=" w-full ">
            </div>

            <div class="w-full">
                <div> E-Mail</div>
                <input type="text" class=" w-full ">
            </div>

            <div class="">
                <div>Home Address</div>
                <input type="text" class=" w-full ">
            </div>

            <div class="  ">
                <div>Country</div>
                <input type="text" class=" w-full ">
            </div>
        </div>

        <div class=" p-0.5 bg-yellow-600"></div>
        <div class=" space-y-3 p-2">
            <div class="  flex items-center  w-full">
                <div class=" w-fit">Phone Number</div>

                <div class=" w-full">
                    <input type="text" class=" w-full">
                </div>
            </div>

            <div class="  flex items-center  w-full">
                <div class=" w-fit">D / passport /
                    Licence number</div>

                <div class=" w-full">
                    <input type="text" class=" w-full">
                </div>
            </div>


            <div class="  flex items-center  w-full">
                <div class=" w-fit"> Purpose of card</div>

                <div class=" w-full inline-flex gap-x-2">
                    <div class="inline-flex gap-x-2">
                        <div>
                            <input type="radio" name="" id="">
                        </div>
                        <div>
                            Online Investment
                        </div>
                    </div>

                    <div class="inline-flex gap-x-2">
                        <div>
                            <input type="radio" name="" id="">
                        </div>
                        <div>
                            Profit
                            withdrawal </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endcomponent
