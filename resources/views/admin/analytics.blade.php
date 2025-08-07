@extends('layouts.admin')

@section('title', 'Analytics Dashboard - TechCorp Solutions')
@section('page-title', 'Analytics Dashboard')
@section('page-description', 'Website performance metrics and user insights')

@section('content')
<!-- Metrics Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">Page Views</p>
                <p class="text-3xl font-bold text-slate-800">{{ $data['metrics']['page_views']['value'] }}</p>
                <p class="text-sm text-emerald-600 font-medium">{{ $data['metrics']['page_views']['change'] }} from last month</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">Bounce Rate</p>
                <p class="text-3xl font-bold text-slate-800">{{ $data['metrics']['bounce_rate']['value'] }}</p>
                <p class="text-sm text-emerald-600 font-medium">{{ $data['metrics']['bounce_rate']['change'] }} from last month</p>
            </div>
            <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"/>
                </svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">Avg. Session</p>
                <p class="text-3xl font-bold text-slate-800">{{ $data['metrics']['avg_session']['value'] }}</p>
                <p class="text-sm text-emerald-600 font-medium">{{ $data['metrics']['avg_session']['change'] }} from last month</p>
            </div>
            <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-600">Conversion Rate</p>
                <p class="text-3xl font-bold text-slate-800">{{ $data['metrics']['conversion_rate']['value'] }}</p>
                <p class="text-sm text-emerald-600 font-medium">{{ $data['metrics']['conversion_rate']['change'] }} from last month</p>
            </div>
            <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Traffic Chart - Fixed Dimensions -->
    <div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6">
        <h3 class="text-lg font-semibold text-slate-800 mb-4">Weekly Traffic</h3>
        <div class="w-full overflow-x-auto">
            <div style="width: 500px; height: 300px; min-width: 500px;">
                <canvas id="trafficChart" width="500" height="300"></canvas>
            </div>
        </div>
        <p class="text-sm text-slate-500 mt-4">*Optimized for desktop viewing - scroll horizontally on smaller screens</p>
    </div>

    <!-- Traffic Sources -->
    <div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6">
        <h3 class="text-lg font-semibold text-slate-800 mb-6">Traffic Sources</h3>
        <div class="space-y-4">
            @foreach($data['traffic_sources'] as $source)
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-4 h-4 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full"></div>
                    <span class="text-slate-700 font-medium">{{ $source['source'] }}</span>
                </div>
                <div class="flex items-center space-x-3">
                    <span class="text-slate-600">{{ number_format($source['visitors']) }}</span>
                    <div class="w-20 bg-slate-200 rounded-full h-2">
                        <div class="bg-gradient-to-r from-blue-500 to-purple-600 h-2 rounded-full" style="width: {{ $source['percentage'] }}%"></div>
                    </div>
                    <span class="text-sm font-medium text-slate-700 w-12">{{ $source['percentage'] }}%</span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Performance Insights -->
<div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6">
    <h3 class="text-lg font-semibold text-slate-800 mb-6">Performance Insights</h3>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="text-center p-6 bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl">
            <div class="w-12 h-12 bg-blue-500 rounded-xl flex items-center justify-center mx-auto mb-4">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                </svg>
            </div>
            <h4 class="font-semibold text-slate-800 mb-2">Growing Traffic</h4>
            <p class="text-sm text-slate-600">Website traffic has increased by 18.2% this month, showing strong user engagement.</p>
        </div>

        <div class="text-center p-6 bg-gradient-to-br from-emerald-50 to-teal-50 rounded-xl">
            <div class="w-12 h-12 bg-emerald-500 rounded-xl flex items-center justify-center mx-auto mb-4">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <h4 class="font-semibold text-slate-800 mb-2">Better Engagement</h4>
            <p class="text-sm text-slate-600">Average session duration improved by 12.8%, indicating better content quality.</p>
        </div>

        <div class="text-center p-6 bg-gradient-to-br from-purple-50 to-pink-50 rounded-xl">
            <div class="w-12 h-12 bg-purple-500 rounded-xl flex items-center justify-center mx-auto mb-4">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
            <h4 class="font-semibold text-slate-800 mb-2">Higher Conversions</h4>
            <p class="text-sm text-slate-600">Conversion rate increased by 2.1%, resulting in more successful user actions.</p>
        </div>
    </div>
</div>

<script>
// Traffic Chart
const trafficCtx = document.getElementById('trafficChart').getContext('2d');
new Chart(trafficCtx, {
    type: 'line',
    data: {
        labels: @json($data['chart_data']['labels']),
        datasets: [{
            label: 'Visitors',
            data: @json($data['chart_data']['visitors']),
            borderColor: 'rgb(99, 102, 241)',
            backgroundColor: 'rgba(99, 102, 241, 0.1)',
            tension: 0.4,
            fill: true,
            pointBackgroundColor: 'rgb(99, 102, 241)',
            pointBorderColor: '#fff',
            pointBorderWidth: 2,
            pointRadius: 6
        }]
    },
    options: {
        responsive: false,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: true
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return value.toLocaleString();
                    }
                }
            }
        }
    }
});
</script>
@endsection