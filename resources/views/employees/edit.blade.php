<x-app-layout>
    <div class="max-w-4xl mx-auto py-10 px-4 sm:px-6">

        <!-- Flash Validation Notifications -->
        <x-flash-message />

        <!-- Form Card Container -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

            <!-- Card Header Header -->
            <div class="px-6 py-5 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                <div>
                    <h1 class="text-xl font-bold text-gray-900 tracking-tight">
                        Edit Employee Details
                    </h1>
                    <p class="text-xs text-gray-500 mt-0.5">
                        Modify profile settings, compensation data, and role assignments for this personnel record.
                    </p>
                </div>

                <a href="{{ route('employees.index') }}"
                    class="inline-flex items-center bg-white hover:bg-gray-50 border border-gray-300 text-gray-700 px-4 py-2 rounded-xl transition duration-150 text-xs font-semibold shadow-sm gap-1.5">
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Back
                </a>
            </div>

            <!-- Form Execution Root -->
            <form
                action="{{ route('employees.update', $employee->id) }}"
                method="POST"
                enctype="multipart/form-data"
                class="p-6 sm:p-8 space-y-6">

                @csrf
                @method('PUT')

                <!-- Main Fields Inclusion Block (Automatically shares your beautiful new layout) -->
                @include('employees._form')

                <!-- Card Footer Execution Button Row -->
                <div class="pt-5 border-t border-gray-100 flex justify-end items-center gap-3">
                    <a href="{{ route('employees.index') }}"
                        class="px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 rounded-xl transition duration-150">
                        Cancel
                    </a>

                    <button
                        type="submit"
                        class="inline-flex justify-center items-center bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white font-medium text-sm px-6 py-2.5 rounded-xl transition duration-150 shadow-sm">
                        Update Employee Record
                    </button>
                </div>

            </form>
        </div>
    </div>
</x-app-layout>