<x-app-layout :title="'Profile & Security | LUXE'" :robots="'noindex, nofollow'">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-10 pt-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <x-account-nav />

            <div class="lg:col-span-9 space-y-10">
                <!-- Personal Details -->
                <form action="{{ route('account.profile.update') }}" method="POST" class="border border-luxe-border bg-white p-6 sm:p-8 space-y-5">
                    @csrf
                    @method('PATCH')
                    <h1 class="font-serif text-3xl font-light">Personal Profile</h1>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="label-luxe">Full Name</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="input-luxe">
                            @error('name') <p class="mt-1 text-xs text-luxe-danger">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="label-luxe">Telephone</label>
                            <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}" class="input-luxe">
                            @error('phone') <p class="mt-1 text-xs text-luxe-danger">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="label-luxe">Email Address</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="input-luxe">
                        @error('email') <p class="mt-1 text-xs text-luxe-danger">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit" class="btn-luxe">Save Profile Changes</button>
                </form>

                <!-- Password Security -->
                <form action="{{ route('account.password.update') }}" method="POST" class="border border-luxe-border bg-white p-6 sm:p-8 space-y-5">
                    @csrf
                    @method('PUT')
                    <h2 class="font-serif text-2xl font-light">Change Password</h2>

                    <div>
                        <label class="label-luxe">Current Password</label>
                        <input type="password" name="current_password" required class="input-luxe">
                        @error('current_password') <p class="mt-1 text-xs text-luxe-danger">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="label-luxe">New Password</label>
                            <input type="password" name="password" required class="input-luxe">
                            @error('password') <p class="mt-1 text-xs text-luxe-danger">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="label-luxe">Confirm New Password</label>
                            <input type="password" name="password_confirmation" required class="input-luxe">
                        </div>
                    </div>

                    <button type="submit" class="btn-luxe-outline">Update Password</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
