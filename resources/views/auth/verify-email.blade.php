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
                    {{ __('messages.verify_email') }}
                </p>

                <div class="mx-auto mt-4" style="width: 55px; height: 3px; background-color: #c5a46d;"></div>
            </div>

            <!-- Content -->
            <div class="px-8 py-7">

                <h2 class="text-xl font-bold text-center mb-3" style="color: #142536;">
                    {{ __('messages.verify_email') }}
                </h2>

                <p class="text-sm text-center mb-6 text-gray-500">
                    {{ __('messages.verify_email_description') }}
                </p>

                @if (session('status') == 'verification-link-sent')
                    <div class="mb-5 p-3 rounded-lg text-sm text-center" style="background-color: #f0fdf4; color: #15803d;">
                        {{ __('messages.verification_link_sent') }}
                    </div>
                @endif

                <!-- Resend Verification Email -->
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf

                    <x-button type="submit" class="w-full justify-center py-3 rounded-lg text-white font-bold"
                        style="background-color: #c5a46d; border: none;">
                        {{ __('messages.resend_verification_email') }}
                    </x-button>
                </form>

                <!-- Actions -->
                <div class="flex flex-col items-center gap-4 mt-6">

                    <a href="{{ route('profile.show') }}" class="text-sm font-medium underline" style="color: #a88a54;">
                        {{ __('messages.edit_profile') }}
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit" class="text-sm font-medium underline" style="color: #a88a54;">
                            {{ __('messages.logout') }}
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-guest-layout>