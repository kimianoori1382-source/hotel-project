<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center px-4 py-8"
        style="background: linear-gradient(135deg, #142536 0%, #203b52 60%, #142536 100%);">

        <div class="w-full mx-auto bg-white rounded-2xl shadow-2xl overflow-hidden"
            style="max-width: 460px; border-radius: 20px; padding: 20px;">

            <!-- Header -->
            <div class="text-center px-8 pt-7 pb-5" style="background-color: #f8f7f4;">

                <a href="{{ url('/') }}">
                    <img src="{{ asset('images/logo.png') }}" alt="Espinas Palace Hotel" class="mx-auto mb-3"
                        style="width: 65px; height: 65px; object-fit: contain; border-radius: 50px;">
                </a>

                <h1 class="text-2xl font-bold mb-2" style="color: #142536;">
                    Espinas Palace Hotel
                </h1>

                <p class="text-sm" style="color: #8b795e;">
                    {{ __('messages.reset_password') }}
                </p>

                <div class="mx-auto mt-4" style="width: 55px; height: 3px; background-color: #c5a46d;"></div>
            </div>

            <!-- Form -->
            <div class="px-8 py-7">

                <h2 class="text-xl font-bold text-center mb-3" style="color: #142536;">
                    {{ __('messages.reset_password') }}
                </h2>

                <p class="text-sm text-center mb-6 text-gray-500">
                    {{ __('messages.reset_password_description') }}
                </p>

                <x-validation-errors class="mb-4" />

                <form method="POST" action="{{ route('password.update') }}">
                    @csrf

                    <input type="hidden" name="token" value="{{ $request->route('token') }}">

                    <!-- Email -->
                    <div>
                        <x-label for="email" value="{{ __('messages.email') }}" class="font-semibold"
                            style="color: #203b52;" />

                        <x-input id="email"
                            class="block mt-2 w-full rounded-lg border-gray-300 focus:border-yellow-600 focus:ring-yellow-600"
                            type="email" name="email" :value="old('email', $request->email)" required autofocus
                            autocomplete="username" />
                    </div>

                    <!-- Password -->
                    <div class="mt-4">
                        <x-label for="password" value="{{ __('messages.password') }}" class="font-semibold"
                            style="color: #203b52;" />

                        <x-input id="password"
                            class="block mt-2 w-full rounded-lg border-gray-300 focus:border-yellow-600 focus:ring-yellow-600"
                            type="password" name="password" required autocomplete="new-password" />
                    </div>

                    <!-- Confirm Password -->
                    <div class="mt-4">
                        <x-label for="password_confirmation" value="{{ __('messages.confirm_password') }}"
                            class="font-semibold" style="color: #203b52;" />

                        <x-input id="password_confirmation"
                            class="block mt-2 w-full rounded-lg border-gray-300 focus:border-yellow-600 focus:ring-yellow-600"
                            type="password" name="password_confirmation" required autocomplete="new-password" />
                    </div>

                    <!-- Reset Button -->
                    <div class="mt-6">
                        <x-button class="w-full justify-center py-3 rounded-lg text-white font-bold"
                            style="background-color: #c5a46d; border: none;">
                            {{ __('messages.reset_password') }}
                        </x-button>
                    </div>

                </form>

                <div class="text-center mt-7 pt-5 border-t border-gray-200">
                    <a href="{{ route('login') }}" class="text-sm font-bold hover:underline" style="color: #a88a54;">
                        {{ __('messages.back_to_login') }}
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-guest-layout>