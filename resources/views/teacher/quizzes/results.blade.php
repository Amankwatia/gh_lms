@extends('layouts.lms')

@section('title', 'Quiz Results - ' . $quiz->title)

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center gap-4">
            <a href="{{ route('teacher.quizzes.show', $quiz) }}" class="text-gray-500 hover:text-gray-700">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Quiz Results</h1>
                <p class="text-gray-600">{{ $quiz->title }}</p>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    @if(isset($statistics))
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <div class="text-sm text-gray-600">Total Attempts</div>
            <div class="text-2xl font-bold text-gray-900">{{ $statistics['total_attempts'] ?? 0 }}</div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <div class="text-sm text-gray-600">Completed</div>
            <div class="text-2xl font-bold text-green-600">{{ $statistics['completed'] ?? 0 }}</div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <div class="text-sm text-gray-600">Average Score</div>
            <div class="text-2xl font-bold text-indigo-600">
                {{ isset($statistics['average_score']) ? number_format($statistics['average_score'], 1) : '0' }} / {{ $quiz->total_marks }}
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4">
            <div class="text-sm text-gray-600">Pass Rate</div>
            <div class="text-2xl font-bold text-blue-600">
                {{ isset($statistics['pass_rate']) ? number_format($statistics['pass_rate'], 1) : '0' }}%
            </div>
        </div>
    </div>
    @endif

    <!-- Score Distribution -->
    @if(isset($statistics['score_distribution']) && count($statistics['score_distribution']) > 0)
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Score Distribution</h2>
        <div class="grid grid-cols-5 gap-2">
            @foreach(['0-20' => 'bg-red-500', '21-40' => 'bg-orange-500', '41-60' => 'bg-yellow-500', '61-80' => 'bg-blue-500', '81-100' => 'bg-green-500'] as $range => $color)
                @php
                    $count = $statistics['score_distribution'][$range] ?? 0;
                    $total = max($statistics['total_attempts'], 1);
                    $percentage = ($count / $total) * 100;
                @endphp
                <div class="text-center">
                    <div class="h-32 flex items-end justify-center mb-2">
                        <div class="{{ $color }} rounded-t" style="width: 40px; height: {{ max($percentage, 5) }}%;"></div>
                    </div>
                    <div class="text-xs text-gray-600">{{ $range }}%</div>
                    <div class="text-sm font-medium">{{ $count }}</div>
                </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Attempts Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">All Attempts</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Student</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Attempt #</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Started</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Completed</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Duration</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Score</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Grade</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($quiz->attempts ?? [] as $attempt)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">
                                {{ $attempt->student->user->name ?? 'Unknown' }}
                            </div>
                            <div class="text-sm text-gray-500">
                                {{ $attempt->student->user->email ?? '' }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $attempt->attempt_number ?? 1 }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $attempt->started_at ? $attempt->started_at->format('M d, g:i A') : 'N/A' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            @if($attempt->completed_at)
                                {{ $attempt->completed_at->format('M d, g:i A') }}
                            @else
                                <span class="text-yellow-600">In Progress</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            @if($attempt->started_at && $attempt->completed_at)
                                {{ $attempt->started_at->diffForHumans($attempt->completed_at, true) }}
                            @else
                                -
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($attempt->score !== null)
                                <span class="text-sm font-medium {{ $attempt->score >= $quiz->total_marks * 0.5 ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $attempt->score }} / {{ $quiz->total_marks }}
                                </span>
                            @else
                                <span class="text-sm text-gray-500">Pending</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($attempt->score !== null)
                                @php
                                    $percentage = ($attempt->score / max($quiz->total_marks, 1)) * 100;
                                    if ($percentage >= 80) $grade = 'A';
                                    elseif ($percentage >= 70) $grade = 'B';
                                    elseif ($percentage >= 60) $grade = 'C';
                                    elseif ($percentage >= 50) $grade = 'D';
                                    else $grade = 'F';
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                    {{ $grade === 'A' ? 'bg-green-100 text-green-800' : '' }}
                                    {{ $grade === 'B' ? 'bg-blue-100 text-blue-800' : '' }}
                                    {{ $grade === 'C' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                    {{ $grade === 'D' ? 'bg-orange-100 text-orange-800' : '' }}
                                    {{ $grade === 'F' ? 'bg-red-100 text-red-800' : '' }}">
                                    {{ $grade }}
                                </span>
                            @else
                                <span class="text-sm text-gray-500">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No attempts yet</h3>
                            <p class="mt-1 text-sm text-gray-500">Students haven't taken this quiz yet.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
