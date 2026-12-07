@extends('layouts/front')
@section('title', __('hostystats::lang.status_page.title'))
@section('styles')
    <style>
        .hostystats-monitor > summary { list-style: none; }
        .hostystats-monitor > summary::-webkit-details-marker { display: none; }
        .hostystats-monitor[open] .hostystats-chevron { transform: rotate(180deg); }
    </style>
@endsection
@section('content')
    @php
        $__global = match ($globalStatus) {
            'down' => ['bi-x-circle-fill', 'text-red-700 bg-red-100 dark:bg-red-800/30 dark:text-red-500'],
            'degraded' => ['bi-exclamation-triangle-fill', 'text-yellow-800 bg-yellow-100 dark:bg-yellow-800/30 dark:text-yellow-500'],
            'maintenance' => ['bi-tools', 'text-blue-800 bg-blue-100 dark:bg-blue-500/10 dark:text-blue-500'],
            default => ['bi-check-circle-fill', 'text-teal-800 bg-teal-100 dark:bg-teal-500/10 dark:text-teal-500'],
        };
    @endphp
    <div class="{{ theme_metadata('layout_classes', 'max-w-[85rem] px-4 py-10 sm:px-6 lg:px-8 lg:py-14 mx-auto') }}">
        <div class="max-w-2xl mx-auto text-center mb-10 lg:mb-14">
            <h2 class="text-2xl font-bold md:text-4xl md:leading-tight dark:text-white">{{ __('hostystats::lang.status_page.title') }}</h2>
            <p class="mt-1 text-gray-600 dark:text-gray-400">{{ __('hostystats::lang.status_page.subheading') }}</p>
        </div>

        <div class="max-w-4xl mx-auto">
            {{-- État global --}}
            <div class="rounded-xl p-5 mb-4 flex flex-wrap items-center justify-between gap-3 {{ $__global[1] }}">
                <div class="flex items-center gap-x-3">
                    <i class="bi {{ $__global[0] }} text-2xl leading-none"></i>
                    <h3 class="text-lg font-semibold">{{ __('hostystats::lang.status_page.global.'.$globalStatus) }}</h3>
                </div>
                <span class="text-sm opacity-80">{{ __('hostystats::lang.status_page.last_update', ['date' => now()->format('d/m/Y H:i')]) }}</span>
            </div>

            @if ($activeMessage)
                @include('hostystats::partials.maintenance-alert', ['message' => $activeMessage, 'affectedCount' => count($affectedMonitorIds)])
            @endif

            @forelse ($categories as $category)
                @php($__monitors = $monitorsByCategory->get($category->id, collect()))
                <div class="flex flex-col bg-white border border-gray-200 shadow-sm rounded-xl mb-6 dark:bg-slate-900 dark:border-gray-700 dark:shadow-slate-700/[.7]">
                    <div class="flex items-center justify-between gap-4 border-b border-gray-200 rounded-t-xl py-3 px-4 md:px-5 dark:border-gray-700">
                        <div class="min-w-0">
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-white">{{ $category->name }}</h3>
                            @if ($category->description)
                                <p class="text-sm text-gray-500 dark:text-gray-400">{{ $category->description }}</p>
                            @endif
                        </div>
                        <span class="text-xs text-gray-500 dark:text-gray-400 whitespace-nowrap">{{ __('hostystats::lang.common.monitors_count', ['count' => $__monitors->count()]) }}</span>
                    </div>

                    <div class="divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse ($__monitors as $monitor)
                            @php
                                $__status = $monitor->effectiveStatus($activeMessage);
                                $__meta = array_filter([
                                    $monitor->last_response_time_ms ? $monitor->last_response_time_ms.' ms' : null,
                                    $monitor->last_http_code ? 'HTTP '.$monitor->last_http_code : null,
                                ]);
                            @endphp
                            <details class="hostystats-monitor">
                                <summary class="cursor-pointer flex items-center justify-between gap-4 py-3 px-4 md:px-5 hover:bg-gray-50 dark:hover:bg-slate-800">
                                    <span class="min-w-0">
                                        <span class="block font-medium text-gray-800 dark:text-gray-200 truncate">{{ $monitor->name }}</span>
                                        <span class="block text-xs text-gray-500 dark:text-gray-400">
                                            {{ strtoupper($monitor->type) }}@if (count($__meta)) • {{ implode(' • ', $__meta) }}@endif
                                        </span>
                                    </span>
                                    <span class="flex items-center gap-3 shrink-0">
                                        @include('hostystats::partials.status-badge', ['status' => $__status])
                                        <i class="bi bi-chevron-down text-gray-400 transition-transform hostystats-chevron"></i>
                                    </span>
                                </summary>
                                <div class="px-4 md:px-5 pb-4 pt-1">
                                    @if ($monitor->description)
                                        <p class="text-sm text-gray-600 dark:text-gray-400 mb-3">{{ $monitor->description }}</p>
                                    @endif
                                    @include('hostystats::partials.uptime-bar', ['slots' => $slotsByMonitor[$monitor->id] ?? []])
                                    <div class="flex flex-wrap justify-between gap-2 mt-3 text-xs text-gray-500 dark:text-gray-400">
                                        <span>{{ __('hostystats::lang.common.every_seconds', ['seconds' => (int) $monitor->interval_sec]) }}</span>
                                        <span>
                                            {{ __('hostystats::lang.common.last_check') }} :
                                            {{ $monitor->last_checked_at ? $monitor->last_checked_at->diffForHumans() : __('hostystats::lang.common.never') }}
                                        </span>
                                    </div>
                                </div>
                            </details>
                        @empty
                            <p class="py-3 px-4 md:px-5 text-sm text-gray-500 dark:text-gray-400">{{ __('hostystats::lang.status_page.empty_category') }}</p>
                        @endforelse
                    </div>
                </div>
            @empty
                <div class="bg-white border border-gray-200 shadow-sm rounded-xl p-6 text-center text-sm text-gray-600 dark:bg-slate-900 dark:border-gray-700 dark:text-gray-400">
                    {{ __('hostystats::lang.status_page.empty') }}
                </div>
            @endforelse
        </div>
    </div>
@endsection
