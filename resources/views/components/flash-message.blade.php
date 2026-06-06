@if(session('success'))
<div id="flash-success-container"
    class="animate-slide-in mb-5 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3.5 text-emerald-800 shadow-sm transition-all duration-300">

    <div class="mt-0.5 shrink-0 text-emerald-600">
        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
    </div>

    <div class="flex-1 text-sm font-medium leading-relaxed">
        {{ session('success') }}
    </div>

    <button type="button"
        onclick="document.getElementById('flash-success-container').remove()"
        class="shrink-0 rounded-lg p-0.5 text-emerald-500 hover:bg-emerald-100 transition duration-150">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
    </button>
</div>
@endif

@if(session('error'))
<div id="flash-error-container"
    class="animate-slide-in mb-5 flex items-start gap-3 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3.5 text-rose-800 shadow-sm transition-all duration-300">

    <div class="mt-0.5 shrink-0 text-rose-600">
        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
        </svg>
    </div>

    <div class="flex-1 text-sm font-medium leading-relaxed">
        {{ session('error') }}
    </div>

    <button type="button"
        onclick="document.getElementById('flash-error-container').remove()"
        class="shrink-0 rounded-lg p-0.5 text-rose-500 hover:bg-rose-100 transition duration-150">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
    </button>
</div>
@endif

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const successMessage = document.getElementById('flash-success-container');
        if (successMessage) {
            setTimeout(() => {
                successMessage.style.opacity = '0';
                setTimeout(() => successMessage.remove(), 300);
            }, 4500); // Fades away completely after 4.5 seconds
        }
    });
</script>