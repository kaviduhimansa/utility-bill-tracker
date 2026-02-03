<x-guest-layout>
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gradient-to-br from-blue-50 to-white relative overflow-hidden">
        
        <div class="absolute top-0 -left-4 w-72 h-72 bg-blue-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob"></div>
        <div class="absolute -bottom-8 right-20 w-72 h-72 bg-purple-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob animation-delay-4000"></div>

        <div class="w-full sm:max-w-md mt-6 px-8 py-10 bg-white/80 backdrop-blur-md shadow-2xl overflow-hidden sm:rounded-3xl border border-white/20 transform transition-all duration-500">
            
            <div class="flex flex-col items-center mb-6 animate-fade-in-down">
                <a href="/">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-16 h-16 mb-2">
                </a>
                <h2 class="text-2xl font-black text-gray-800 uppercase tracking-tighter">Create <span class="text-blue-600">Account</span></h2>
                <p class="text-gray-400 text-xs font-bold uppercase tracking-widest">Join UtilityTrack Sri Lanka</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <div class="animate-fade-in animation-delay-100">
                    <x-input-label for="name" :value="__('Full Name')" class="text-xs font-bold uppercase text-gray-500" />
                    <x-text-input id="name" class="block mt-1 w-full bg-gray-50/50 border-gray-100 rounded-xl" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div class="animate-fade-in animation-delay-200">
                    <x-input-label for="email" :value="__('Email Address')" class="text-xs font-bold uppercase text-gray-500" />
                    <x-text-input id="email" class="block mt-1 w-full bg-gray-50/50 border-gray-100 rounded-xl" type="email" name="email" :value="old('email')" required autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <div class="animate-fade-in animation-delay-300">
                    <x-input-label for="password" :value="__('Password')" class="text-xs font-bold uppercase text-gray-500" />
                    <x-text-input id="password" class="block mt-1 w-full bg-gray-50/50 border-gray-100 rounded-xl" type="password" name="password" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <div class="animate-fade-in animation-delay-400">
                    <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-xs font-bold uppercase text-gray-500" />
                    <x-text-input id="password_confirmation" class="block mt-1 w-full bg-gray-50/50 border-gray-100 rounded-xl" type="password" name="password_confirmation" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>

                <div class="flex flex-col items-center gap-4 mt-6 animate-fade-in animation-delay-500">
                    <button class="w-full bg-blue-600 hover:bg-blue-700 text-white font-black py-4 rounded-2xl shadow-lg transition transform active:scale-95 uppercase tracking-widest text-sm">
                        {{ __('Register') }}
                    </button>

                    <a class="text-sm text-gray-600 hover:text-blue-600 font-bold transition" href="{{ route('login') }}">
                        {{ __('Already registered?') }}
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>

<style>
    @keyframes blob {
        0% { transform: translate(0px, 0px) scale(1); }
        33% { transform: translate(30px, -50px) scale(1.1); }
        66% { transform: translate(-20px, 20px) scale(0.9); }
        100% { transform: translate(0px, 0px) scale(1); }
    }
    .animate-blob { animation: blob 7s infinite; }
    .animation-delay-4000 { animation-delay: 4s; }
    
    @keyframes fadeInDown {
        0% { opacity: 0; transform: translateY(-20px); }
        100% { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in-down { animation: fadeInDown 0.8s ease-out; }
    
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    .animate-fade-in { animation: fadeIn 0.5s ease-out forwards; opacity: 0; }
    .animation-delay-100 { animation-delay: 0.1s; }
    .animation-delay-200 { animation-delay: 0.2s; }
    .animation-delay-300 { animation-delay: 0.3s; }
    .animation-delay-400 { animation-delay: 0.4s; }
    .animation-delay-500 { animation-delay: 0.5s; }
</style>