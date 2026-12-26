<x-app-layout :title="'Create Client Account | LUXE'" :robots="'noindex, nofollow'">
    <div class="max-w-md mx-auto px-4 sm:px-6 pt-16 pb-12">
        <div class="text-center mb-10">
            <p class="eyebrow-luxe">Private Membership</p>
            <h1 class="mt-2 font-serif text-4xl font-light">Create Account</h1>
            <p class="mt-2 text-xs text-luxe-muted">Enjoy streamlined checkout, saved addresses, and real-time order tracking.</p>
        </div>

        <form action="{{ route('register.store') }}" method="POST" class="border border-luxe-border bg-white p-8 space-y-5">
            @csrf

            <div>
                <label for="name" class="label-luxe">Full Name</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus class="input-luxe">
                @error('name')
                    <p class="mt-1.5 text-xs text-luxe-danger">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="label-luxe">Email Address</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required class="input-luxe">
                @error('email')
                    <p class="mt-1.5 text-xs text-luxe-danger">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="phone" class="label-luxe">Telephone (Optional)</label>
                <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" placeholder="+91 98200 00000" class="input-luxe">
                @error('phone')
                    <p class="mt-1.5 text-xs text-luxe-danger">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="label-luxe">Password (Min. 8 chars with letters & numbers)</label>
                <input id="password" type="password" name="password" required class="input-luxe">
                @error('password')
                    <p class="mt-1.5 text-xs text-luxe-danger">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="label-luxe">Confirm Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required class="input-luxe">
            </div>

            <button type="submit" class="btn-luxe w-full py-3.5">
                Register Account
            </button>

            <p class="text-center text-xs text-luxe-muted pt-3 border-t border-luxe-border">
                Already registered?
                <a href="{{ route('login') }}" class="text-luxe-ink font-medium underline underline-offset-4 ml-1">Sign In</a>
            </p>
        </form>
    </div>
</x-app-layout>
