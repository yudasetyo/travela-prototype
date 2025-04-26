{{-- <x-guest-layout>
    <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="phone_number" :value="__('Phone Number')" />
            <x-text-input id="phone_number" class="block mt-1 w-full" type="number" name="phone_number" :value="old('phone_number')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('phone_number')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="avatar" :value="__('Avatar')" />
            <x-text-input id="avatar" class="block mt-1 w-full" type="file" name="avatar" :value="old('avatar')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('avatar')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout> --}}

<!doctype html>
<html>
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="{{ asset('output.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    </head>
    <body class="font-poppins text-black">
        <section id="content" class="max-w-[640px] w-full mx-auto bg-[#F9F2EF] min-h-screen">
            <div class="w-full min-h-screen flex flex-col items-center justify-center py-[46px] px-4 gap-8">
            <div class="w-[calc(100%-26px)] rounded-[20px] overflow-hidden relative">
                <img src="assets/backgrounds/Asset-signup.png" class="w-full h-full object-contain" alt="background">
            </div>
            <form action="{{ route('register') }}" method="POST" class="flex flex-col w-full bg-white p-[24px_16px] gap-8 rounded-[22px] items-center" enctype="multipart/form-data">
                @csrf
                <div class="flex flex-col gap-1 text-center">
                    <h1 class="font-semibold text-2xl leading-[42px] ">Sign Up</h1>
                    <p class="text-sm leading-[25px] tracking-[0.6px] text-darkGrey">Enter valid data to create your account</p>
                </div>
                <div class="flex flex-col gap-[15px] w-full max-w-[311px]">
                <div class="flex flex-col gap-1 w-full">
                    <p class="font-semibold">Avatar</p>
                    <div class="flex items-center gap-3 p-[16px_12px] border border-[#BFBFBF] rounded-xl focus-within:border-[#4D73FF] transition-all duration-300 overflow-hidden">
                    <div class="w-4 h-4 flex shrink-0">
                        <img src="assets/icons/gallery-2.svg" alt="icon">
                    </div>
                    <x-text-input id="avatar" class="block mt-1 w-full" type="file" name="avatar" :value="old('avatar')" required/>
                    </div>
                    <x-input-error :messages="$errors->get('avatar')" class="mt-2" />
                </div>
                <div class="flex flex-col gap-1 w-full">
                    <p class="font-semibold">Full Name</p>
                    <div class="flex items-center gap-3 p-[16px_12px] border border-[#BFBFBF] rounded-xl focus-within:border-[#4D73FF] transition-all duration-300">
                    <div class="w-4 h-4 flex shrink-0">
                        <img src="assets/icons/user-flat-black.svg" alt="icon">
                    </div>
                    <input type="text" name="name" class="appearance-none outline-none w-full text-sm placeholder:text-[#BFBFBF] tracking-[0.35px]" placeholder="Write your full name">
                    </div>
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>
                <div class="flex flex-col gap-1 w-full">
                    <p class="font-semibold">Phone Number</p>
                    <div class="flex items-center gap-3 p-[16px_12px] border border-[#BFBFBF] rounded-xl focus-within:border-[#4D73FF] transition-all duration-300">
                    <div class="w-4 h-4 flex shrink-0">
                        <img src="assets/icons/call.svg" alt="icon">
                    </div>
                    <input type="tel" name="phone_number" class="appearance-none outline-none w-full text-sm placeholder:text-[#BFBFBF] tracking-[0.35px]" placeholder="Your valid phone number">
                    </div>
                    <x-input-error :messages="$errors->get('phone_number')" class="mt-2" />
                </div>
                <div class="flex flex-col gap-1 w-full">
                    <p class="font-semibold">Email Address</p>
                    <div class="flex items-center gap-3 p-[16px_12px] border border-[#BFBFBF] rounded-xl focus-within:border-[#4D73FF] transition-all duration-300">
                    <div class="w-4 h-4 flex shrink-0">
                        <img src="assets/icons/sms.svg" alt="icon">
                    </div>
                    <input type="email" name="email" class="appearance-none outline-none w-full text-sm placeholder:text-[#BFBFBF] tracking-[0.35px]" placeholder="Your email address">
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>
                <div class="flex flex-col gap-1 w-full">
                    <p class="font-semibold">Password</p>
                    <div class="flex items-center gap-3 p-[16px_12px] border border-[#BFBFBF] rounded-xl focus-within:border-[#4D73FF] transition-all duration-300">
                    <div class="w-4 h-4 flex shrink-0">
                        <img src="assets/icons/password-lock.svg" alt="icon">
                    </div>
                    <input type="password" id="password" name="password" class="appearance-none outline-none w-full text-sm placeholder:text-[#BFBFBF] tracking-[0.35px]" placeholder="Enter your valid password">
                    <button type="button" class="reveal-password w-4 h-4 flex shrink-0" onclick="togglePasswordVisibility('password', this)">
                        <img src="assets/icons/password-eye.svg" class="see-password" alt="icon">
                        <img src="assets/icons/password-eye-slash.svg" class="hide-password hidden" alt="icon">
                    </button>
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>
                <div class="flex flex-col gap-1 w-full">
                    <p class="font-semibold">Confirm Password</p>
                    <div class="flex items-center gap-3 p-[16px_12px] border border-[#BFBFBF] rounded-xl focus-within:border-[#4D73FF] transition-all duration-300">
                    <div class="w-4 h-4 flex shrink-0">
                        <img src="assets/icons/password-lock.svg" alt="icon">
                    </div>
                    <input type="password" id="confirm-password" name="password_confirmation" class="appearance-none outline-none w-full text-sm placeholder:text-[#BFBFBF] tracking-[0.35px]" placeholder="Confirm your valid password">
                    <button type="button" class="reveal-password w-4 h-4 flex shrink-0" onclick="togglePasswordVisibility('confirm-password', this)">
                        <img src="assets/icons/password-eye.svg" class="see-password" alt="icon">
                        <img src="assets/icons/password-eye-slash.svg" class="hide-password hidden" alt="icon">
                    </button>
                    </div>
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>
                </div>
                <button type="submit" class="bg-[#4D73FF] p-[16px_24px] w-full max-w-[311px] rounded-[10px] text-center text-white font-semibold hover:bg-[#06C755] transition-all duration-300">Sign up</button>
                <p class="text-center text-sm tracking-035 text-darkGrey">Already have account? <a href="{{ route('login') }}" class="text-[#4D73FF] font-semibold tracking-[0.6px]">Sign In</a></p>
            </form>
            </div>
        </section>

        <script src="js/reveal-password.js"></script>
        <script>
            document.getElementById('upload-file').addEventListener('click', function() {
                // Trigger the file input
                document.getElementById('file').click();
            });

            document.getElementById('file').addEventListener('change', function() {
                // Get the file name
                var fileName = this.files[0].name;

                // Update the file name text and show the file info
                document.getElementById('fileName').textContent = fileName;
                document.getElementById('file-info').classList.remove('hidden');
                document.getElementById('placeholder').classList.add('hidden');
                document.getElementById('chosse-file-dummy-btn').classList.add('hidden');
            });
        </script>
    </body>
</html>