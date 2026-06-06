<x-app-layout>

    <div class="max-w-7xl mx-auto py-8 px-4">

        <div class="flex justify-between items-center mb-6">

            <h1 class="text-2xl font-bold">
                Employees
            </h1>

            <div class="flex gap-2 items-center">
                <a href="{{ route('employees.create') }}"
                    class="bg-indigo-600 text-white px-4 py-2 rounded">
                    Add Employee
                </a>
                <a
                    href="{{ route('employees.trash') }}"
                    class="bg-gray-700 text-white px-4 py-2 rounded">
                    Trash
                </a>
            </div>

        </div>

        <!-- @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
        @endif -->
        <x-flash-message />

        <div class="my-6 bg-white p-4 rounded-xl border border-gray-100 shadow-sm">
            <form method="GET" action="" class="space-y-3 sm:space-y-0">
                <div class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-center">

                    <div class="relative flex-1">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Search employee by name or email..."
                            class="block w-full pl-9 pr-4 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition duration-150 text-gray-700 placeholder-gray-400">
                    </div>

                    <div class="min-w-[180px]">
                        <select
                            name="designation"
                            class="block w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition duration-150 bg-white text-gray-700 cursor-pointer">

                            <option value="">All Designations</option>

                            @if($designations)
                                @foreach($designations as $designation)
                                    <option value="{{ $designation }}" {{ request('designation') === $designation ? 'selected' : '' }}>
                                        {{ $designation }}
                                    </option>
                                @endforeach
                            @endif

                            <option value="Laravel Developer" {{ request('designation') === 'Laravel Developer' ? 'selected' : '' }}>
                                Laravel Developer
                            </option>

                            <option value="PHP Developer" {{ request('designation') === 'PHP Developer' ? 'selected' : '' }}>
                                PHP Developer
                            </option>

                            <option value="Frontend Developer" {{ request('designation') === 'Frontend Developer' ? 'selected' : '' }}>
                                Frontend Developer
                            </option>
                        </select>
                    </div>

                    <div class="flex items-center gap-2">
                        <button
                            type="submit"
                            class="flex-1 sm:flex-initial inline-flex justify-center items-center bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white text-sm font-medium px-5 py-2 rounded-lg transition duration-150 shadow-sm">
                            Filter
                        </button>

                        @if(request('search') || request('designation'))
                        <a href="{{ url()->current() }}"
                            class="inline-flex justify-center items-center bg-gray-100 hover:bg-gray-200 text-gray-600 hover:text-gray-800 text-sm font-medium px-4 py-2 rounded-lg transition duration-150">
                            Clear
                        </a>
                        @endif
                    </div>

                </div>
            </form>
        </div>

        <!-- List Table -->
        <div class="bg-white shadow rounded-lg overflow-hidden border border-gray-200">
            <table class="w-full text-sm text-left text-gray-600">
                <thead class="bg-gray-200 text-xs font-semibold uppercase text-gray-700 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4">Image</th>
                        <th class="px-6 py-4">Name</th>
                        <th class="px-6 py-4">Email</th>
                        <th class="px-6 py-4">Designation</th>
                        <th class="px-6 py-4">Salary</th>
                        <th class="px-6 py-4 text-center">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200 bg-white">
                    @forelse($employees as $employee)
                    <tr class="odd:bg-white even:bg-gray-50/50 hover:bg-gray-100/80 transition-colors duration-150">

                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($employee->image)
                            <img
                                src="{{ asset('storage/' . $employee->image) }}"
                                alt="{{ $employee->name }}"
                                class="w-14 h-14 rounded-full object-contain shadow-sm ring-2 ring-gray-100">
                            @else
                            <img
                                src="{{ asset('images/no-image.png') }}"
                                alt="No Image"
                                class="w-14 h-14 rounded-full object-cover shadow-sm ring-2 ring-gray-100">
                            @endif
                        </td>

                        <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                            {{ $employee->name }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            {{ $employee->email }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            {{ $employee->designation }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap font-mono text-gray-900">
                            ₹{{ number_format($employee->salary, 2) }}
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('employees.edit', $employee->id) }}"
                                    class="bg-amber-500 hover:bg-amber-600 text-white text-xs font-medium px-3 py-1.5 rounded transition duration-150 shadow-sm">
                                    Edit
                                </a>

                                <form
                                    action="{{ route('employees.destroy', $employee->id) }}"
                                    method="POST"
                                    class="inline-block">
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        onclick="return confirm('Delete employee?')"
                                        type="submit"
                                        class="bg-red-600 hover:bg-red-700 text-white text-xs font-medium px-3 py-1.5 rounded transition duration-150 shadow-sm">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-10 text-center text-gray-400 font-medium bg-gray-50/50">
                            <div class="flex flex-col items-center justify-center space-y-2">
                                <span>No Employees Found</span>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $employees->links() }}
        </div>

    </div>

</x-app-layout>