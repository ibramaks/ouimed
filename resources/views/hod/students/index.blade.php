@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Students</h1>
        <a href="{{ route('hod.students.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
            + Add Student
        </a>
    </div>

    <table class="min-w-full bg-white border border-gray-200 shadow-sm rounded-lg">
        <thead class="bg-gray-100">
            <tr>
                <th class="py-2 px-4 border-b">Name</th>
                <th class="py-2 px-4 border-b">Email</th>
                <th class="py-2 px-4 border-b">Role</th>
            </tr>
        </thead>
        <tbody>
            @forelse($students as $student)
                <tr class="hover:bg-gray-50">
                    <td class="py-2 px-4 border-b">{{ $student->name }}</td>
                    <td class="py-2 px-4 border-b">{{ $student->email }}</td>
                    <td class="py-2 px-4 border-b">Student</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center py-4">No students found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
