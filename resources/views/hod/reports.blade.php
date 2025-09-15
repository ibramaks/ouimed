@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-10 px-4 sm:px-6 lg:px-8">

    <h2 class="text-3xl font-bold text-center text-blue-600 mb-8">
        <i class="bi bi-bar-chart"></i> Weekly Reports
    </h2>

    {{-- Date Filter --}}
    <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
        <div>
            <label class="block text-gray-700 font-semibold mb-1">From</label>
            <input type="date" name="from" value="{{ $from->toDateString() }}" class="w-full border-gray-300 rounded shadow-sm p-2">
        </div>
        <div>
            <label class="block text-gray-700 font-semibold mb-1">To</label>
            <input type="date" name="to" value="{{ $to->toDateString() }}" class="w-full border-gray-300 rounded shadow-sm p-2">
        </div>
        <div class="flex items-end">
            <button type="submit" class="w-full bg-blue-600 text-white font-semibold py-2 rounded hover:bg-blue-700 transition">
                <i class="bi bi-filter"></i> Filter
            </button>
        </div>
    </form>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4 mb-10">
        @foreach($counts as $status => $count)
            <div class="bg-white rounded shadow p-4 text-center">
                <h6 class="text-gray-600 font-medium capitalize">{{ $status }}</h6>
                <p class="text-2xl font-bold text-gray-800">{{ $count }}</p>
            </div>
        @endforeach

        <div class="flex gap-2 mb-4">
    <a href="{{ route('hod.reports.pdf', ['from' => $from->toDateString(), 'to' => $to->toDateString()]) }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
        PDF <i class="bi bi-file-earmark-pdf"></i>
    </a>

    <a href="{{ route('hod.reports.excel', ['from' => $from->toDateString(), 'to' => $to->toDateString()]) }}" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition">
        Excel <i class="bi bi-file-earmark-excel"></i>
    </a>
</div>

    </div>

    {{-- Peak Hours Chart --}}
    <div class="bg-white rounded shadow p-6">
        <h5 class="text-gray-700 font-semibold mb-4">Peak Appointment Hours</h5>
        <canvas id="peakChart" class="w-full h-64"></canvas>
    </div>

</div>

{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('peakChart').getContext('2d');
const peakChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: {!! json_encode($peak->pluck('hour')) !!},
        datasets: [{
            label: 'Appointments',
            data: {!! json_encode($peak->pluck('c')) !!},
            backgroundColor: 'rgba(54, 162, 235, 0.6)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            tooltip: { mode: 'index', intersect: false }
        },
        scales: {
            x: { title: { display: true, text: 'Hour of Day' } },
            y: { beginAtZero: true, title: { display: true, text: 'Number of Appointments' } }
        }
    }
});
</script>
@endsection
