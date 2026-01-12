<x-guest-layout>

    <div class="flex flex-col items-center justify-center mb-6">
        <div class="bg-orange-500 text-white rounded-full h-20 w-20 flex items-center justify-center text-3xl font-bold shadow-lg transform hover:scale-110 transition duration-300">
            { }
        </div>
    </div>

    <h2 class="text-center text-2xl font-bold text-gray-700 mb-6 font-sans">
        Login ke akun Anda
    </h2>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full p-2 border border-gray-300 rounded focus:ring-orange-500 focus:border-orange-500"
                          type="email" name="email" :value="old('email')" required autofocus autocomplete="username"
                          placeholder="Masukkan email..." />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mb-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full p-2 border border-gray-300 rounded focus:ring-orange-500 focus:border-orange-500"
                            type="password"
                            name="password"
                            required autocomplete="current-password"
                            placeholder="Masukkan password..." />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between mb-6">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-orange-500 shadow-sm focus:ring-orange-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Biarkan tetap masuk') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="underline text-sm text-blue-600 hover:text-blue-800 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                    {{ __('Lupa Password?') }}
                </a>
            @endif
        </div>

        <div class="mb-3">
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded shadow transition duration-200">
                Login
            </button>
        </div>

        <div>
            <a href="{{ route('register') }}" class="block w-full text-center bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-3 px-4 rounded shadow transition duration-200">
                Register (Daftar)
            </a>
        </div>

    </form>
</x-guest-layout>
