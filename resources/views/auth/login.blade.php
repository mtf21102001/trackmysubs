<x-guest-split-layout>
    
    <div class="sm:mx-auto sm:w-full sm:max-w-md mb-8">
        <h2 class="text-center text-2xl font-bold leading-9 tracking-tight text-white">Sign in to your account</h2>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-medium leading-6 text-gray-300">Email address</label>
            <div class="mt-2 text-white">
                <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email') }}" 
                    class="block w-full rounded-md border-0 bg-white/5 py-2.5 px-3 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-accent-primary sm:text-sm sm:leading-6 placeholder:text-gray-500 transition-all duration-200"
                    placeholder="name@company.com">
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <div class="flex items-center justify-between">
                <label for="password" class="block text-sm font-medium leading-6 text-gray-300">Password</label>
                @if (Route::has('password.request'))
                    <div class="text-sm">
                        <a href="{{ route('password.request') }}" class="font-semibold text-accent-primary hover:text-accent-primary/80 transition">Forgot password?</a>
                    </div>
                @endif
            </div>
            <div class="mt-2">
                <input id="password" name="password" type="password" autocomplete="current-password" required 
                    class="block w-full rounded-md border-0 bg-white/5 py-2.5 px-3 text-white shadow-sm ring-1 ring-inset ring-white/10 focus:ring-2 focus:ring-inset focus:ring-accent-primary sm:text-sm sm:leading-6 placeholder:text-gray-500 transition-all duration-200"
                    placeholder="••••••••">
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center">
            <input id="remember_me" name="remember" type="checkbox" class="h-4 w-4 rounded border-white/10 bg-white/5 text-accent-primary focus:ring-accent-primary focus:ring-offset-gray-900">
            <label for="remember_me" class="ml-2 block text-sm leading-6 text-gray-300">Remember me</label>
        </div>

        <div>
            <button type="submit" class="flex w-full justify-center rounded-md bg-accent-primary px-3 py-2.5 text-sm font-semibold leading-6 text-black shadow-sm hover:bg-accent-primary/90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent-primary transition-all duration-200 hover:shadow-lg hover:shadow-accent-primary/30">
                Sign in
            </button>
        </div>
    </form>
    
    <!-- Admin Note (Optional / Hidden or Minimal) -->
    <!--
    <p class="mt-10 text-center text-sm text-gray-500">
        Not a member? <span class="font-semibold leading-6 text-gray-400">Contact your administrator</span>
    </p>
    -->
</x-guest-split-layout>