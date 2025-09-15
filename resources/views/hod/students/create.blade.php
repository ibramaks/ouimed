@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto bg-white p-6 rounded-lg shadow-md">
    <h1 class="text-2xl font-bold mb-6">Add New Student</h1>

    @if ($errors->any())
        <div class="mb-4 p-3 bg-red-100 text-red-700 rounded-lg">
            <ul class="list-disc ml-4">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('hod.students.store') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label class="block text-gray-700">Full Name</label>
            <input type="text" name="name" value="{{ old('name') }}" 
                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-blue-300" required>
        </div>

        <div>
            <label class="block text-gray-700">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" 
                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-blue-300" required>
        </div>

        <div>
            <label class="block text-gray-700">Password</label>
            <input type="password" name="password" 
                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-blue-300" required>
        </div>

        <div>
            <label class="block text-gray-700">Confirm Password</label>
            <input type="password" name="password_confirmation" 
                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-blue-300" required>
        </div>

        <button type="submit" 
                class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
            Save Student
        </button>
    </form>
</div>
@endsection
