<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">{{ __('Forgot your password? No problem. Enter your email address and we will send you a password reset link.') }}</div>
    <x-auth-session-status class="mb-4" :status="session('status')" />
    <form method="POST" action="{{ route('password.email') }}">@csrf
        <x-input-label for="email" :value="__('Email')" /><x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus /><x-input-error :messages="$errors->get('email')" />
        <x-primary-button>{{ __('Email Password Reset Link') }}</x-primary-button>
    </form>
</x-guest-layout>
