<x-heading></x-heading>
    <div class="w-full h-screen h-full flex items start">
        <div class="relative w-1/2 h-full flex flex-col">
            <div class="absolute top-[20%] left-[10%] flex flex-col">
                <h1 class="text-4xl text-white font-extrabold my-4">Turn your Ideas into reality</h1>
                <p class="text-xl text-white font-normal ">Welcome to your personal page</p>
            </div>
            <img src="https://images.unsplash.com/photo-1618220179428-22790b461013?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=654&q=80" alt="" class="w-full h-full object-cover object-fill">
        </div>
        <div class="w-1/2 h-full bg-gray-300 flex flex-col p-20 justify-between items-center">
            <h1 class="text-black text-base">NunoMarquesLogo</h1>

            <div class="w-full flex flex-col max-w-[400px]">
                <div class="w-full flex flex-col mb-5">
                    <h3 class="text-2xl font-semibold mb-4">Login</h3>
                    <p class="text-sm mb-2">Welcome Back! Please enter your details.</p>
                </div>
                <div class="w-full flex flex-col">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="w-full flex flex-col">
                            <label for="email" class="mb-2 font-bold  " >{{ __('Email Address') }}</label>
                                <input id="email"  type="email" class="w-full text-black py-4 border-t-0 border-l-0 border-r-0 border-black outline-none focus:outline-none bg-transparent   @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                                @error('email')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                        </div>

                        <div class="w-full flex flex-col mt-2">
                            <label for="password" class="mb-2 font-bold  ">{{ __('Password') }}</label>
                            <input id="password" type="password" class="w-full text-black py-4 border-t-0 border-l-0 border-r-0 border-black outline-none focus:outline-none bg-transparent @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">

                                @error('password')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                        </div>

                        <div class="w-full flex items-center justify-between mt-3">
                            <div class="w-full flex items-center">
                                <input class="w-4 h-4 mr-2" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>

                                <label class="text-sm" for="remember">
                                        {{ __('Remember Me') }}
                                </label>
                            </div>
                                @if (Route::has('password.request'))
                                    <a class="text-sm font-medium whitespace-nowrap cursor-pointer underline underline-offset-2" href="{{ route('password.request') }}">
                                        {{ __('Forgot Your Password?') }}
                                    </a>
                                @endif
                        </div>

                        <div class="w-full flex flex-col my-4">
                            <button type="submit" class="w-full bg-black rounded-md p-4 text-center flex items-center justify-center  text-white">
                                {{ __('Login') }}
                            </button>

                        </div>
                        <div class="w-full flex flex-col my-4">
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="w-full bg-white border border-black rounded-md p-4 text-center flex items-center justify-center  text-black">Register</a>
                            @endif
                        </div>
                    </form>
                    <div class="w-full flex items-center justify-center relative py-2">
                        <div class="w-full h-[1px] bg-black" >
                        </div>
                    </div>
                    <div class="w-full text-blue-500 my-2 font-semibold bg-white border border-black rounded-md p-4 text-center flex items-center justify-center"><i class="fa-brands fa-google mx-2"></i>Sign In With Google  </div>
                </div>
            </div>
            <div class="w-full flex items-center justify-center">
                <p class="text-sm font-normal text-black">Don't have a account? <span class="font-semibold underline-offset"></span></p>
            </div>
        </div>

    </div>
