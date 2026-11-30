<x-layouts.custom title="Login">
    <div class="container" style="max-width: 480px; margin-top: 48px;">
        <div class="card">
            <img src="{{ asset('images/simboluks.png') }}" alt="Logo UKS" style="display: block; width: 88px; height: auto; margin: 0 auto 16px;">
            <h1 class="card-title login-title" style="margin-bottom: 24px;">Login</h1>

            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="form-input">
                    @error('email') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required autocomplete="current-password" class="form-input">
                    @error('password') <span class="error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="remember" class="rounded border-gray-300">
                        <span class="text-sm">{{ __('Remember me') }}</span>
                    </label>
                </div>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-sm" style="color: var(--primary); text-decoration: none; display: block; margin-bottom: 16px;">{{ __('Forgot your password?') }}</a>
                @endif

                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 8px; justify-content: center;">Log in</button>
            </form>
        </div>
    </div>
</x-layouts.custom>