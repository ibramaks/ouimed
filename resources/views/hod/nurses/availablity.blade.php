@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Nurse Availability</h1>
    <table class="table-auto w-full border-collapse border border-gray-300">
        <thead class="bg-gray-100">
            <tr>
                <th class="border px-4 py-2">Nurse</th>
                <th class="border px-4 py-2">Status</th>
                <th class="border px-4 py-2">Shift</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($nurses as $nurse)
                <tr>
                    <td class="border px-4 py-2">{{ $nurse->name }}</td>
                    <td class="border px-4 py-2">
                        <span class="{{ $nurse->status == 'On Duty' ? 'text-green-500' : 'text-gray-500' }}">
                            {{ $nurse->status }}
                        </span>
                    </td>
                    <td class="border px-4 py-2">
                        @if($nurse->availabilities->first())
                            {{ $nurse->availabilities->first()->start_time }} - {{ $nurse->availabilities->first()->end_time }}
                        @else
                            Not Available Today
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
