@component('layouts.guest')
    <form action="{{ route('login.post') }}" method="post">
        @csrf
        <div class="LoginModal-topContent">

            <h2 class="LoginModal-heading">Log In</h2>
            <div>
                <div class="FormControlBox FormControlBox--withFloatLabel LoginModal-emailInput">
                    <input class="FormControlBox-input FormControl" id="inputLoginModalLogin" type="text" name="email"
                        placeholder="Email or Username">
                    <label for="inputLoginModalLogin" class="FormControlBox-label">Email or Username</label>
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>
                <div class="FormControlBox FormControlBox--withFloatLabel LoginModal-passwordInput">
                    <input class="FormControlBox-input FormControl" id="inputLoginModalPassword" type="password"
                        name="password" placeholder="Password">
                    <label for="inputLoginModalPassword" class="FormControlBox-label">Password</label>
                    <span class="FormControlBox-inputIcon icon-eye js-showHidePassword"></span>
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>
                <p class="LoginModal-forgotPassword">
                    <a href="{{ route('password.request') }}" class=" text-black underline font-semibold">
                        Forgot your password?
                    </a>
                </p>
            </div>
        </div>

        <div class="dsm js-loginSignUpModal-loginContent u-isHidden">
            <button class="LoginModal-mainButton Button Button--primary js-loginBtnAction js-recaptchaLoginBtn">Log
                In</button>
            <div class="LoginModal-switchTab">Don't have an account? <button
                    class="Button Button--text Button--textSmall js-loginSignupLink" data-link-target="signUp">Join
                    Now</button></div>
        </div>
        <button class="LoginModal-mainButton Button Button--primary js-signUpBtnAction">Log in</button>
        <div class="LoginModal-switchTab">Don't have an account?
            <a class=" text-black underline font-semibold" href="{{ route('register') }}">
                join
                now
            </a>
        </div>
    </form>
@endcomponent
