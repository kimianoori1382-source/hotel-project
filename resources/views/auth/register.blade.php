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
                    {{ __('messages.create_account') }}
                </p>

                <div class="mx-auto mt-4" style="width: 55px; height: 3px; background-color: #c5a46d;"></div>
            </div>

            <!-- Form -->
            <div class="px-8 py-7">

                <h2 class="text-xl font-bold text-center mb-2" style="color: #142536;">
                    {{ __('messages.register') }}
                </h2>

                <p class="text-sm text-center mb-6 text-gray-500">
                    {{ __('messages.enter_registration_info') }}
                </p>

                <x-validation-errors class="mb-4" />

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <!-- Name -->
                    <div>
                        <x-label for="name" value="{{ __('messages.name') }}" class="font-semibold"
                            style="color: #203b52;" />

                        <x-input id="name"
                            class="block mt-2 w-full rounded-lg border-gray-300 focus:border-yellow-600 focus:ring-yellow-600"
                            type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                    </div>

                    <!-- Email -->
                    <div class="mt-4">
                        <x-label for="email" value="{{ __('messages.email') }}" class="font-semibold"
                            style="color: #203b52;" />

                        <x-input id="email"
                            class="block mt-2 w-full rounded-lg border-gray-300 focus:border-yellow-600 focus:ring-yellow-600"
                            type="email" name="email" :value="old('email')" required autocomplete="username" />
                    </div>

                    <!-- Phone -->
                    <div class="mt-4">
                        <x-label for="phone" value="{{ __('messages.phone_number') }}" class="font-semibold"
                            style="color: #203b52;" />

                        <x-input id="phone"
                            class="block mt-2 w-full rounded-lg border-gray-300 focus:border-yellow-600 focus:ring-yellow-600"
                            type="text" name="phone" :value="old('phone')" required autocomplete="tel" />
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

                    <!-- Terms and Privacy -->
                    @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                                        <div class="mt-5">
                                            <x-label for="terms">
                                                <div class="flex items-start">
                                                    <x-checkbox name="terms" id="terms" required />

                                                    <div class="ms-2 text-sm text-gray-600">
                                                        {!! __('messages.agree_terms', [
                            'terms_of_service' => '<a target="_blank" href="' . route('terms.show') . '" class="underline hover:text-gray-900">' . __('messages.terms_of_service') . '</a>',
                            'privacy_policy' => '<a target="_blank" href="' . route('policy.show') . '" class="underline hover:text-gray-900">' . __('messages.privacy_policy') . '</a>',
                        ]) !!}
                                                    </div>
                                                </div>
                                            </x-label>
                                        </div>
                    @endif

                    <!-- Register Button -->
                    <div class="mt-6">
                        <x-button class="w-full justify-center py-3 rounded-lg text-white font-bold"
                            style="background-color: #c5a46d; border: none;">
                            {{ __('messages.register') }}
                        </x-button>
                    </div>
                </form>

                <!-- Login Link -->
                <div class="text-center mt-7 pt-5 border-t border-gray-200">
                    <span class="text-sm text-gray-500">
                        {{ __('messages.already_registered') }}
                    </span>

                    <a href="{{ route('login') }}" class="text-sm font-bold ms-1 hover:underline"
                        style="color: #a88a54;">
                        {{ __('messages.login') }}
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-guest-layout>