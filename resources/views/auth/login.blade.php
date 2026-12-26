<x-app-layout :title="'Sign In | LUXE Client Portal'" :robots="'noindex, nofollow'">
    <div class="max-w-md mx-auto px-4 sm:px-6 pt-16 pb-12">
        <div class="text-center mb-10">
            <p class="eyebrow-luxe">Client Concierge</p>
            <h1 class="mt-2 font-serif text-4xl font-light">Sign In</h1>
            <p class="mt-2 text-xs text-luxe-muted">Access your orders, parcel tracking, saved addresses, and wishlist.</p>
        </div>

        <form action="{{ route('login.attempt') }}" method="POST" class="border border-luxe-border bg-white p-8 space-y-5">
            @csrf

            <div>
                <label for="email" class="label-luxe">Email Address</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="input-luxe">
                @error('email')
                    <p class="mt-1.5 text-xs text-luxe-danger">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="label-luxe">Password</label>
                <input id="password" type="password" name="password" required class="input-luxe">
                @error('password')
                    <p class="mt-1.5 text-xs text-luxe-danger">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between text-xs">
                <label class="inline-flex items-center gap-2 cursor-pointer text-luxe-muted">
                    <input type="checkbox" name="remember" value="1" class="accent-luxe-ink">
                    <span>Keep me signed in</span>
                </label>
            </div>

            <button type="submit" class="btn-luxe w-full py-3.5">
                Sign In
            </button>

            <p class="text-center text-xs text-luxe-muted pt-3 border-t border-luxe-border">
                New to LUXE?
                <a href="{{ route('register') }}" class="text-luxe-ink font-medium underline underline-offset-4 ml-1">Create an Account</a>
            </p>
        </form>

        @if (! app()->isProduction())
            <div class="mt-6 border border-luxe-border bg-luxe-surface/70 p-4 text-[11px] text-luxe-muted space-y-1.5">
                <p class="font-semibold uppercase tracking-[0.16em] text-luxe-ink">Portfolio Demo Credentials</p>
                <p><strong>Client:</strong> <code class="text-luxe-ink">aria.mehta@example.com</code> / <code class="text-luxe-ink">LuxeClient@2026</code></p>
                <p><strong>Admin:</strong> <code class="text-luxe-ink">admin@luxe-atelier.test</code> / <code class="text-luxe-ink">LuxeAdmin@2026</code></p>
            </div>
        @endif
    </div>
</x-app-layout>
