@component('layouts.guest')
    <form action="{{ route('register.post') }}" method="post">
        @csrf
        <div class="LoginModal-topContent">

            <h2 class="LoginModal-heading"> Join now </h2>
            <div>

                <div class="FormControlBox FormControlBox--withFloatLabel LoginModal-emailInput">
                    <input class="FormControlBox-input FormControl" id="inputLoginModalLoginName" type="text" name="name"
                        value="{{ old('name') }}" placeholder="Name">
                    <label for="inputLoginModalLoginName" class="FormControlBox-label">Name </label>
                </div>
                <x-input-error :messages="$errors->get('name')" class="mt-2" />

                <div class="FormControlBox FormControlBox--withFloatLabel LoginModal-emailInput">
                    <input class="FormControlBox-input FormControl" id="inputLoginModalLogin" type="text" name="email"
                        {{ old('email') }} placeholder="Email or Username">
                    <label for="inputLoginModalLogin" class="FormControlBox-label">Email </label>
                </div>
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                <div class="FormControlBox FormControlBox--withFloatLabel LoginModal-passwordInput">
                    <input class="FormControlBox-input FormControl" id="inputLoginModalPassword" type="password"
                        name="password" placeholder="Password">
                    <label for="inputLoginModalPassword" class="FormControlBox-label">Password</label>
                    <span class="FormControlBox-inputIcon icon-eye js-showHidePassword"></span>
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-2" />

                <div class="FormControlBox FormControlBox--withFloatLabel LoginModal-passwordInput">
                    <input class="FormControlBox-input FormControl" id="inputLoginModalPasswordConfirmation" type="password"
                        name="password_confirmation" placeholder="Confirm Password">
                    <label for="inputLoginModalPasswordConfirmation" class="FormControlBox-label">Confirm password</label>
                    <span class="FormControlBox-inputIcon icon-eye js-showHidePassword"></span>
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-2" />

            </div>
        </div>

        <div class="dsm js-loginSignUpModal-loginContent u-isHidden">
            <button
                class="LoginModal-mainButton Button Button--primary js-loginBtnAction js-recaptchaLoginBtn">Register</button>
            <div class="LoginModal-switchTab">Don't have an account? <button
                    class="Button Button--text Button--textSmall js-loginSignupLink" data-link-target="signUp">Join
                    Now</button></div>
        </div>
        <button class="LoginModal-mainButton Button Button--primary js-signUpBtnAction">Log in</button>
        <div class="LoginModal-switchTab">Already have an account?
            <a class=" text-black underline font-semibold" href="{{ route('login') }}">
                Log in
            </a>
        </div>
    </form>
@endcomponent
