<x-guest-layout>
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gradient-to-br from-blue-50 to-white relative overflow-hidden">
        
        <div class="absolute top-0 -left-4 w-72 h-72 bg-blue-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob"></div>
        <div class="absolute top-0 -right-4 w-72 h-72 bg-purple-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob animation-delay-2000"></div>
        <div class="absolute -bottom-8 left-20 w-72 h-72 bg-green-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob animation-delay-4000"></div>

        <div class="w-full sm:max-w-md mt-6 px-8 py-10 bg-white/80 backdrop-blur-md shadow-2xl overflow-hidden sm:rounded-3xl border border-white/20 transform transition-all duration-500 hover:scale-[1.01]">
            
            <div class="flex flex-col items-center mb-8 animate-fade-in-down">
                <a href="/">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-20 h-20 mb-4 drop-shadow-lg">
                </a>
                <h2 class="text-2xl font-black text-gray-800 uppercase tracking-tighter">Welcome <span class="text-blue-600">Back</span></h2>
                <p class="text-gray-400 text-sm font-bold uppercase tracking-widest">UtilityTrack Sri Lanka</p>
            </div>

            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

                <div class="animate-fade-in animation-delay-200">
                    <x-input-label for="email" :value="__('Email')" class="text-xs font-bold uppercase text-gray-500" />
                    <x-text-input id="email" class="block mt-1 w-full border-gray-100 bg-gray-50/50 rounded-xl focus:ring-blue-500 focus:border-blue-500 transition-all duration-300" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div class="mt-4 animate-fade-in animation-delay-400">
                    <x-input-label for="password" :value="__('Password')" class="text-xs font-bold uppercase text-gray-500" />
                    <x-text-input id="password" class="block mt-1 w-full border-gray-100 bg-gray-50/50 rounded-xl focus:ring-blue-500 focus:border-blue-500 transition-all duration-300" type="password" name="password" required autocomplete="current-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div class="block mt-4 flex justify-between items-center animate-fade-in animation-delay-600">
                    <label for="remember_me" class="inline-flex items-center">
                        <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500" name="remember">
                        <span class="ms-2 text-sm text-gray-600 font-medium">{{ __('Remember me') }}</span>
                    </label>
                    @if (Route::has('password.request'))
                        <a class="text-sm text-blue-600 hover:text-blue-800 font-bold transition" href="{{ route('password.request') }}">
                            {{ __('Forgot password?') }}
                        </a>
                    @endif
                </div>

                <div class="flex items-center justify-end mt-8 animate-fade-in animation-delay-800">
                    <button class="w-full bg-blue-600 hover:bg-blue-700 text-white font-black py-4 rounded-2xl shadow-lg shadow-blue-200 transform transition active:scale-95 uppercase tracking-widest text-sm">
                        {{ __('Log in') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>

<style>
    /* Custom Animations for Internship Viva Impact */
    @keyframes blob {
        0% { transform: translate(0px, 0px) scale(1); }
        33% { transform: translate(30px, -50px) scale(1.1); }
        66% { transform: translate(-20px, 20px) scale(0.9); }
        100% { transform: translate(0px, 0px) scale(1); }
    }
    .animate-blob { animation: blob 7s infinite; }
    .animation-delay-2000 { animation-delay: 2s; }
    .animation-delay-4000 { animation-delay: 4s; }
    
    .animate-fade-in-down {
        animation: fadeInDown 0.8s ease-out;
    }
    @keyframes fadeInDown {
        0% { opacity: 0; transform: translateY(-20px); }
        100% { opacity: 1; transform: translateY(0); }
    }
</style>