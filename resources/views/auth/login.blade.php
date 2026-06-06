<x-guest-layout>
    <div class="w-full max-w-xl mx-auto px-4">

        <div class="bg-white rounded-2xl border border-gray-100 shadow-xl p-8 sm:p-10 relative overflow-hidden">

            <div class="absolute top-0 inset-x-0 h-1.5 bg-gradient-to-r from-indigo-500 to-indigo-600"></div>

            <div class="text-center mb-8">
                <h1 class="text-3xl font-extrabold text-gray-950 tracking-tight">
                    Welcome Back
                </h1>
                <p class="text-sm text-gray-500 mt-2">
                    Sign in to manage your workforce and payroll records.
                </p>
            </div>

            <x-auth-session-status
                class="mb-5 text-sm p-3 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-800"
                :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <div>
                    <x-input-label
                        for="email"
                        :value="__('Email Address')"
                        class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1.5" />

                    <div class="relative rounded-xl">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.206" />
                            </svg>
                        </div>
                        <x-text-input
                            id="email"
                            class="block w-full pl-10 pr-4 py-2.5 text-sm border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition duration-150 text-gray-800 placeholder-gray-400 shadow-sm"
                            type="email"
                            name="email"
                            placeholder="name@company.com"
                            :value="old('email')"
                            required
                            autofocus />
                    </div>

                    <x-input-error
                        :messages="$errors->get('email')"
                        class="mt-2 text-xs font-medium text-rose-600" />
                </div>

                <div>
                    <x-input-label
                        for="password"
                        :value="__('Password')"
                        class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1.5" />

                    <div class="relative rounded-xl">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <x-text-input
                            id="password"
                            class="block w-full pl-10 pr-4 py-2.5 text-sm border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition duration-150 text-gray-800 placeholder-gray-400 shadow-sm"
                            type="password"
                            name="password"
                            placeholder="••••••••"
                            required />
                    </div>

                    <x-input-error
                        :messages="$errors->get('password')"
                        class="mt-2 text-xs font-medium text-rose-600" />
                </div>

                <div class="flex items-center justify-between pt-1">
                    <label class="inline-flex items-center cursor-pointer select-none">
                        <input
                            type="checkbox"
                            name="remember"
                            class="w-4 h-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500/30 focus:ring-offset-0 transition duration-150 cursor-pointer">
                        <span class="ml-2 text-sm text-gray-600 font-medium">
                            Remember Me
                        </span>
                    </label>

                    @if (Route::has('password.request'))
                    <a
                        href="{{ route('password.request') }}"
                        class="text-sm font-semibold text-indigo-600 hover:text-indigo-700 transition duration-150">
                        Forgot Password?
                    </a>
                    @endif
                </div>

                <button
                    type="submit"
                    class="w-full inline-flex justify-center items-center bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white font-semibold text-sm py-3 rounded-xl transition duration-150 shadow-sm mt-2">
                    Sign In
                </button>

            </form>

            <div class="mt-8 text-center border-t border-gray-100 pt-6">
                <span class="text-sm text-gray-500">
                    Don't have an account yet?
                </span>
                <a
                    href="{{ route('register') }}"
                    class="text-sm text-indigo-600 font-bold hover:text-indigo-700 transition duration-150 ml-1">
                    Create Account
                </a>
            </div>

        </div>
    </div>
</x-guest-layout>