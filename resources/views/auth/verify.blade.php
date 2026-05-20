<x-guest-layout>
    <div style="font-size: 40px; margin-left: 150px;">
        <strong>Verification Page</strong>

    </div> <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('verify_code') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="verify_code" :value="__('Verification Code for') . ' ' . $email" />
            <x-text-input id="verify_code" class="block mt-1 w-full" type="text" name="verify_code" required autofocus />
            <x-text-input id="verify_code" :value="$email" class="block mt-1 w-full" type="hidden" name="email" required autofocus />
            <x-input-error :messages="$errors->get('verify_code')" class="mt-2" />
        </div>

        <x-primary-button class="ms-3 btn btn-gradient btn-accent">
            {{ __('verify') }}
        </x-primary-button>



    </form>
</x-guest-layout>
