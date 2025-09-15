@if(session('success'))
    <div class="p-3 mb-4 rounded bg-green-100 text-green-800">{{ session('success') }}</div>
@endif
@if($errors->any())
    <div class="p-3 mb-4 rounded bg-red-100 text-red-800">
        <ul class="list-disc pl-5">
            @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
        </ul>
    </div>
@endif
