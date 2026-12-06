@if ($errors->any())
    <div class="p-2 mb-4 rounded-lg border border-red-600 bg-red-50 text-red-600 text-sm">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

@if (session('success'))
    <div class="p-2 mb-4 rounded-lg border border-green-600 bg-green-50 text-green-600 text-sm">
        {{ session('success') }}
    </div>
@endif