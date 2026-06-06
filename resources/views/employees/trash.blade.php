<x-app-layout>

    <div class="max-w-7xl mx-auto py-8 px-4">

        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-900">
                Trash Employees
            </h1>

            <a href="{{ route('employees.index') }}"
                class="bg-gray-600 hover:bg-gray-700 text-white px-5 py-2 rounded transition duration-150 text-sm font-medium shadow-sm">
                Employees List
            </a>
        </div>

        <x-flash-message />

        <div class="my-10">
            <form method="GET" class="my-4">

                <div class="flex gap-2">

                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search employee..."
                        class="border rounded px-4 py-2 w-full">

                    <button
                        class="bg-indigo-600 text-white px-4 rounded">

                        Search

                    </button>

                </div>

            </form>
        </div>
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
                                class="w-10 h-10 rounded-full object-cover shadow-sm ring-2 ring-gray-100">
                            @else
                            <img
                                src="{{ asset('images/no-image.png') }}"
                                alt="No Image"
                                class="w-10 h-10 rounded-full object-cover shadow-sm ring-2 ring-gray-100">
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

                                <form
                                    action="{{ route('employees.restore', $employee->id) }}"
                                    method="POST"
                                    class="inline-block">
                                    @csrf

                                    <button
                                        type="submit"
                                        class="bg-green-600 hover:bg-green-700 text-white text-xs font-medium px-3 py-1.5 rounded transition duration-150 shadow-sm">
                                        Restore
                                    </button>
                                </form>

                                <form
                                    action="{{ route('employees.forceDestroy', $employee->id) }}"
                                    method="POST"
                                    class="inline-block">
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        onclick="return confirm('Permanently delete this employee? This action cannot be undone.')"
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
                                <span>Trash Bin is Empty</span>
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