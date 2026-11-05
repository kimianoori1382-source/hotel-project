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
                    {{ __('messages.two_factor_authentication') }}
                </p>

                <div class="mx-auto mt-4" style="width: 55px; height: 3px; background-color: #c5a46d;"></div>
            </div>

            <!-- Form -->
            <div class="px-8 py-7" x-data="{ recovery: false }">

                <h2 class="text-xl font-bold text-center mb-3" style="color: #142536;">
                    {{ __('messages.two_factor_authentication') }}
                </h2>

                <p class="text-sm text-center mb-6 text-gray-500" x-show="! recovery">
                    {{ __('messages.two_factor_description') }}
                </p>

                <p class="text-sm text-center mb-6 text-gray-500" x-cloak x-show="recovery">
                    {{ __('messages.recovery_description') }}
                </p>

                <x-validation-errors class="mb-4" />

                <form method="POST" action="{{ route('two-factor.login') }}">
                    @csrf

                    <!-- Authentication Code -->
                    <div x-show="! recovery">
                        <x-label for="code" value="{{ __('messages.code') }}" class="font-semibold"
                            style="color: #203b52;" />

                        <x-input id="code"
                            class="block mt-2 w-full rounded-lg border-gray-300 focus:border-yellow-600 focus:ring-yellow-600"
                            type="text" inputmode="numeric" name="code" autofocus x-ref="code"
                            autocomplete="one-time-code" />
                    </div>

                    <!-- Recovery Code -->
                    <div x-cloak x-show="recovery">
                        <x-label for="recovery_code" value="{{ __('messages.recovery_code') }}" class="font-semibold"
                            style="color: #203b52;" />

                        <x-input id="recovery_code"
                            class="block mt-2 w-full rounded-lg border-gray-300 focus:border-yellow-600 focus:ring-yellow-600"
                            type="text" name="recovery_code" x-ref="recovery_code" autocomplete="one-time-code" />
                    </div>

                    <!-- Actions -->
                    <div class="mt-6">

                        <x-button class="w-full justify-center py-3 rounded-lg text-white font-bold"
                            style="background-color: #c5a46d; border: none;">
                            {{ __('messages.login') }}
                        </x-button>

                        <div class="text-center mt-5">
                            <button type="button" class="text-sm font-medium underline cursor-pointer"
                                style="color: #a88a54;" x-show="! recovery" x-on:click="
                                    recovery = true;
                                    $nextTick(() => { $refs.recovery_code.focus() })
                                ">
                                {{ __('messages.use_recovery_code') }}
                            </button>

                            <button type="button" class="text-sm font-medium underline cursor-pointer"
                                style="color: #a88a54;" x-cloak x-show="recovery" x-on:click="
                                    recovery = false;
                                    $nextTick(() => { $refs.code.focus() })
                                ">
                                {{ __('messages.use_authentication_code') }}
                            </button>
                        </div>

                    </div>
                </form>

            </div>
        </div>
    </div>
</x-guest-layout>