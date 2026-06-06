<x-guest-layout>
    <div class="w-full max-w-xl mx-auto px-4">

        <!-- Registration Card Container -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-xl p-8 sm:p-10 relative overflow-hidden">

            <!-- Visual Branding Accent Line -->
            <div class="absolute top-0 inset-x-0 h-1.5 bg-gradient-to-r from-indigo-500 to-indigo-600"></div>

            <!-- Header Description -->
            <div class="text-center mb-8">
                <h1 class="text-3xl font-extrabold text-gray-950 tracking-tight">
                    Create Account
                </h1>
                <p class="text-sm text-gray-500 mt-2">
                    Register to access the Employee Management System.
                </p>
            </div>

            <!-- Registration Form Root -->
            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                <!-- Name Input Field Block -->
                <div>
                    <x-input-label
                        for="name"
                        :value="__('Full Name')"
                        class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1.5" />

                    <div class="relative rounded-xl">
                        <!-- Icon Slot -->
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <x-text-input
                            id="name"
                            class="block w-full pl-10 pr-4 py-2.5 text-sm border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition duration-150 text-gray-800 placeholder-gray-400 shadow-sm"
                            type="text"
                            name="name"
                            placeholder="John Doe"
                            :value="old('name')"
                            required
                            autofocus
                            autocomplete="name" />
                    </div>

                    <x-input-error
                        :messages="$errors->get('name')"
                        class="mt-2 text-xs font-medium text-rose-600" />
                </div>

                <!-- Email Input Field Block -->
                <div>
                    <x-input-label
                        for="email"
                        :value="__('Email Address')"
                        class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1.5" />

                    <div class="relative rounded-xl">
                        <!-- Icon Slot -->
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
                            autocomplete="username" />
                    </div>

                    <x-input-error
                        :messages="$errors->get('email')"
                        class="mt-2 text-xs font-medium text-rose-600" />
                </div>

                <!-- Password Input Field Block -->
                <div>
                    <x-input-label
                        for="password"
                        :value="__('Password')"
                        class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1.5" />

                    <div class="relative rounded-xl">
                        <!-- Icon Slot -->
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
                            required
                            autocomplete="new-password" />
                    </div>

                    <x-input-error
                        :messages="$errors->get('password')"
                        class="mt-2 text-xs font-medium text-rose-600" />
                </div>

                <!-- Confirm Password Input Field Block -->
                <div>
                    <x-input-label
                        for="password_confirmation"
                        :value="__('Confirm Password')"
                        class="block text-xs font-semibold text-gray-700 uppercase tracking-wider mb-1.5" />

                    <div class="relative rounded-xl">
                        <!-- Icon Slot -->
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <x-text-input
                            id="password_confirmation"
                            class="block w-full pl-10 pr-4 py-2.5 text-sm border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition duration-150 text-gray-800 placeholder-gray-400 shadow-sm"
                            type="password"
                            name="password_confirmation"
                            placeholder="••••••••"
                            required
                            autocomplete="new-password" />
                    </div>

                    <x-input-error
                        :messages="$errors->get('password_confirmation')"
                        class="mt-2 text-xs font-medium text-rose-600" />
                </div>

                <!-- Submit Execution Action Button -->
                <button
                    type="submit"
                    class="w-full inline-flex justify-center items-center bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white font-semibold text-sm py-3 rounded-xl transition duration-150 shadow-sm mt-2">
                    Register Account
                </button>

            </form>

            <!-- Bottom Login Footer Routing Line -->
            <div class="mt-8 text-center border-t border-gray-100 pt-6">
                <span class="text-sm text-gray-500">
                    Already have an account?
                </span>
                <a
                    href="{{ route('login') }}"
                    class="text-sm text-indigo-600 font-bold hover:text-indigo-700 transition duration-150 ml-1">
                    Login Here
                </a>
            </div>

        </div>
    </div>
</x-guest-layout>