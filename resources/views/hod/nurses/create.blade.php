@extends('layouts.app')

@section('content')
<div class="container mx-auto py-5 px-4 max-w-lg">
    <div class="bg-white shadow rounded-lg p-6">
        <h2 class="text-2xl font-bold text-blue-600 mb-4 flex items-center gap-2">
            <i class="bi bi-person-plus-fill"></i> Add Nurse
        </h2>

        <form method="POST" action="{{ route('hod.nurses.store') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-gray-700 font-semibold mb-1">Name</label>
                <input type="text" name="name" value="{{ old('name') }}" 
                    class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400" 
                    placeholder="Enter nurse name">
                @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" 
                    class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400" 
                    placeholder="Enter nurse email">
                @error('email') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-gray-700 font-semibold mb-1">Password</label>
                <input type="password" name="password" 
                    class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400" 
                    placeholder="Enter password">
                @error('password') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <button type="submit" 
                class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded shadow w-full font-semibold">
                <i class="bi bi-person-plus"></i> Add Nurse
            </button>
        </form>
    </div>
</div>
@endsection
