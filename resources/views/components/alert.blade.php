@if (session('success'))
    <div class="mb-4 rounded-md border border-green-300 bg-green-100 px-4 py-3 text-sm font-medium text-green-800">
        {{ session('success') }}
    </div>
@endif