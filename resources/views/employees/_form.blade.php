<div class="space-y-6">

    <div class="flex flex-col items-center justify-center pb-6 border-b border-gray-100">
        <label class="block mb-2 text-xs font-semibold uppercase tracking-wider text-gray-400">
            Profile Photo
        </label>

        <input
            type="file"
            id="employee-image-input"
            name="image"
            accept="image/jpeg,image/png,image/webp,image/jpg"
            class="hidden"
            onchange="previewImage(this)">

        <div
            onclick="document.getElementById('employee-image-input').click()"
            class="relative group w-32 h-32 rounded-full border-2 border-dashed border-gray-300 hover:border-indigo-500 hover:bg-gray-100/50 cursor-pointer overflow-hidden flex items-center justify-center bg-gray-50 transition duration-150 shadow-sm ring-4 ring-gray-50"
            title="Click to choose a photo">

            <img
                id="image-preview"
                src="{{ (isset($employee) && $employee->image) ? asset('storage/' . $employee->image) : asset('images/no-image.png') }}"
                alt="Preview"
                class="w-full h-full object-cover">

            <div class="absolute inset-0 bg-gray-900/60 flex flex-col items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-150 gap-1">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <span class="text-white text-[11px] font-medium tracking-wide">Upload</span>
            </div>
        </div>

        <p class="text-[11px] text-gray-400 mt-2.5">
            Accepted file formats: <span class="font-medium text-gray-500">JPG, JPEG, PNG, WEBP</span>
        </p>

        @error('image')
        <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1 font-medium">
            <span class="w-1 h-1 rounded-full bg-red-500 inline-block"></span> {{ $message }}
        </p>
        @enderror
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Full Name</label>
            <input
                type="text"
                name="name"
                value="{{ old('name', $employee->name ?? '') }}"
                required
                minlength="2"
                maxlength="100"
                placeholder="e.g. John Doe"
                class="block w-full px-3.5 py-2 text-sm border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition duration-150 text-gray-800 placeholder-gray-400 shadow-sm">

            @error('name')
            <p class="text-red-500 text-xs mt-1.5 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Email Address</label>
            <input
                type="email"
                name="email"
                value="{{ old('email', $employee->email ?? '') }}"
                required
                placeholder="e.g. john.doe@company.com"
                class="block w-full px-3.5 py-2 text-sm border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition duration-150 text-gray-800 placeholder-gray-400 shadow-sm">
            
            @error('email')
            <p class="text-red-500 text-xs mt-1.5 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Phone Number</label>
            <input
                type="text"
                name="phone"
                value="{{ old('phone', $employee->phone ?? '') }}"
                required
                pattern="[0-9\s\-\+\(\)]+"
                minlength="7"
                maxlength="10"
                placeholder="e.g. 9876543210"
                class="block w-full px-3.5 py-2 text-sm border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition duration-150 text-gray-800 placeholder-gray-400 shadow-sm">
            
            @error('phone')
            <p class="text-red-500 text-xs mt-1.5 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Job Designation</label>
            <input
                type="text"
                name="designation"
                value="{{ old('designation', $employee->designation ?? '') }}"
                required
                minlength="2"
                maxlength="100"
                placeholder="e.g. Laravel Developer"
                class="block w-full px-3.5 py-2 text-sm border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition duration-150 text-gray-800 placeholder-gray-400 shadow-sm">
            
            @error('designation')
            <p class="text-red-500 text-xs mt-1.5 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <div class="md:col-span-2">
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Gross Salary (INR)</label>
            <div class="relative rounded-xl shadow-sm">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                    <span class="text-gray-400 text-sm font-medium">₹</span>
                </div>
                <input
                    type="number"
                    step="0.01"
                    name="salary"
                    value="{{ old('salary', $employee->salary ?? '') }}"
                    required
                    min="0"
                    max="99999999.99"
                    placeholder="0.00"
                    class="block w-full pl-8 pr-3.5 py-2 text-sm border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition duration-150 text-gray-800 placeholder-gray-400 font-mono">
            </div>
            
            @error('salary')
            <p class="text-red-500 text-xs mt-1.5 font-medium">{{ $message }}</p>
            @enderror
        </div>

    </div>
</div>

<script>
    function previewImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                const previewImg = document.getElementById('image-preview');
                previewImg.src = e.target.result;
                // Ensures image dimensions fit nicely when resetting from placeholders
                previewImg.classList.remove('w-auto', 'h-auto');
                previewImg.classList.add('w-full', 'h-full');
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>