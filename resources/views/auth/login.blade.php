<x-guest-layout>
    <x-auth-session-status class="mb-3" :status="session('status')" />

    @if (session('warning'))
        <div class="alert alert-warning-soft small mb-3" role="alert">{{ session('warning') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <x-input-label for="login" value="Email atau Username" />
            <x-text-input id="login" type="text" name="login" :value="old('login')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('login')" class="mt-1" />
        </div>

        <div class="mb-3">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        <div class="mb-3 form-check">
            <input id="remember_me" type="checkbox" class="form-check-input" name="remember" value="1" @checked(old('remember'))>
            <label for="remember_me" class="form-check-label text-white-50">{{ __('Remember me') }}</label>
        </div>

        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-4">
            <a class="small text-info" href="{{ url('/forgot-password') }}">{{ __('Forgot your password?') }}</a>
            <x-primary-button>{{ __('Log in') }}</x-primary-button>
        </div>
    </form>
</x-guest-layout>
