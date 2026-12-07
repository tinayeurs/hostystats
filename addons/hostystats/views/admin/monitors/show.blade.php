@extends('admin/layouts/admin')
@section('title', $monitor->name)
@section('content')
    @php($__status = $monitor->effectiveStatus($activeMessage))
    <div class="container mx-auto">
        @include('hostystats::admin.partials.nav', ['active' => 'monitors'])
        @include('admin/shared/alerts')

        <div class="card">
            <div class="card-heading">
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">{{ $monitor->name }}</h2>
                        @include('hostystats::partials.status-badge', ['status' => $__status])
                        @unless ($monitor->is_active)
                            <x-badge-state state="disabled" />
                        @endunless
                    </div>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                        {{ strtoupper($monitor->type) }} • <span class="font-mono break-all">{{ $monitor->target }}</span>
                        • {{ $monitor->category?->name ?? '-' }}
                    </p>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('admin.hostystats.monitors.index') }}" class="btn btn-secondary">{{ __('global.back') }}</a>
                    <a href="{{ route('admin.hostystats.monitors.edit', $monitor) }}" class="btn btn-primary"><i class="bi bi-pencil"></i> {{ __('global.edit') }}</a>
                </div>
            </div>

            <h3 class="font-semibold uppercase text-sm text-gray-600 dark:text-gray-400 mt-2 mb-3">{{ __('hostystats::lang.monitors.history') }}</h3>
            @include('hostystats::partials.uptime-bar', ['slots' => $slots])
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">{{ __('hostystats::lang.common.every_seconds', ['seconds' => (int) $monitor->interval_sec]) }}</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="card-sm">
                <div class="card-heading">
                    <h3 class="text-xs font-semibold uppercase text-gray-600 dark:text-gray-400">{{ __('hostystats::lang.common.last_check') }}</h3>
                </div>
                @if ($monitor->last_checked_at)
                    <p class="text-xl font-medium text-gray-800 dark:text-gray-200">{{ $monitor->last_checked_at->diffForHumans() }}</p>
                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ $monitor->last_checked_at->format('d/m/Y H:i:s') }}</p>
                @else
                    <p class="text-xl font-medium text-gray-800 dark:text-gray-200">{{ __('hostystats::lang.common.never') }}</p>
                @endif
            </div>

            <div class="card-sm">
                <div class="card-heading">
                    <h3 class="text-xs font-semibold uppercase text-gray-600 dark:text-gray-400">{{ __('hostystats::lang.monitors.measures') }}</h3>
                </div>
                <dl class="grid grid-cols-2 gap-y-1 text-sm">
                    <dt class="text-gray-500 dark:text-gray-400">{{ __('hostystats::lang.common.response_time') }}</dt>
                    <dd class="font-medium text-gray-800 dark:text-gray-200 text-end">{{ $monitor->last_response_time_ms ? $monitor->last_response_time_ms.' ms' : '-' }}</dd>
                    <dt class="text-gray-500 dark:text-gray-400">{{ __('hostystats::lang.common.http_code') }}</dt>
                    <dd class="font-medium text-gray-800 dark:text-gray-200 text-end">{{ $monitor->last_http_code ?: '-' }}</dd>
                    <dt class="text-gray-500 dark:text-gray-400">{{ __('hostystats::lang.monitors.timeout_ms') }}</dt>
                    <dd class="font-medium text-gray-800 dark:text-gray-200 text-end">{{ $monitor->timeout_ms }} ms</dd>
                    <dt class="text-gray-500 dark:text-gray-400">{{ __('hostystats::lang.monitors.degraded_threshold_ms') }}</dt>
                    <dd class="font-medium text-gray-800 dark:text-gray-200 text-end">{{ $monitor->degraded_threshold_ms }} ms</dd>
                </dl>
            </div>

            <div class="card-sm">
                <div class="card-heading">
                    <h3 class="text-xs font-semibold uppercase text-gray-600 dark:text-gray-400">{{ __('hostystats::lang.monitors.section_state') }}</h3>
                </div>
                <dl class="grid grid-cols-2 gap-y-1 text-sm">
                    <dt class="text-gray-500 dark:text-gray-400">{{ __('hostystats::lang.common.active') }}</dt>
                    <dd class="text-end"><x-badge-state state="{{ $monitor->is_active ? 'yes' : 'no' }}" /></dd>
                    <dt class="text-gray-500 dark:text-gray-400">{{ __('hostystats::lang.monitors.forced_status') }}</dt>
                    <dd class="font-medium text-gray-800 dark:text-gray-200 text-end">
                        {{ $monitor->forced_status ? __('hostystats::lang.status.'.$monitor->forced_status) : __('hostystats::lang.common.none') }}
                    </dd>
                </dl>
                @if ($monitor->last_error)
                    <div class="mt-3 rounded-lg p-3 text-sm text-red-700 bg-red-100 dark:bg-red-800/30 dark:text-red-500 break-words">
                        <strong>{{ __('hostystats::lang.common.error') }} :</strong> {{ $monitor->last_error }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
