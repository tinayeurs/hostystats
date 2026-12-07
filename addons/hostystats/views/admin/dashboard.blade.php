@extends('admin/layouts/admin')
@section('title', __('hostystats::lang.title').' - '.__('hostystats::lang.dashboard.title'))
@section('content')
    @php
        $__kpis = [
            'ok' => ['bi-check-circle-fill', 'bg-teal-100 text-teal-800 dark:bg-teal-500/10 dark:text-teal-500'],
            'degraded' => ['bi-exclamation-triangle-fill', 'bg-yellow-100 text-yellow-800 dark:bg-yellow-800/30 dark:text-yellow-500'],
            'maintenance' => ['bi-tools', 'bg-blue-100 text-blue-800 dark:bg-blue-500/10 dark:text-blue-500'],
            'down' => ['bi-x-circle-fill', 'bg-red-100 text-red-800 dark:bg-red-500/10 dark:text-red-500'],
        ];
    @endphp
    <div class="container mx-auto">
        @include('hostystats::admin.partials.nav', ['active' => 'dashboard'])
        @include('admin/shared/alerts')

        @if ($activeMessage)
            @include('hostystats::partials.maintenance-alert', [
                'message' => $activeMessage,
                'affectedCount' => $activeMessage->monitors->count(),
                'editUrl' => route('admin.hostystats.maintenance'),
            ])
        @endif

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-4">
            @foreach ($__kpis as $__key => [$__icon, $__color])
                <div class="flex flex-col shadow-sm rounded-xl bg-white dark:bg-gray-800">
                    <div class="p-4 md:p-5 flex items-center gap-x-4">
                        <div class="flex-shrink-0 flex justify-center items-center w-[46px] h-[46px] rounded-lg {{ $__color }}">
                            <i class="bi {{ $__icon }}"></i>
                        </div>
                        <div class="grow">
                            <p class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">{{ __('hostystats::lang.dashboard.kpi_'.$__key) }}</p>
                            <h3 class="mt-1 text-xl sm:text-2xl font-medium text-gray-800 dark:text-gray-200">
                                {{ $kpis[$__key] }}
                                <span class="text-sm text-gray-500 dark:text-gray-400">/ {{ $kpis['total'] }}</span>
                            </h3>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="flex flex-col">
            <div class="-m-1.5 overflow-x-auto">
                <div class="p-1.5 min-w-full inline-block align-middle">
                    <div class="card">
                        <div class="card-heading">
                            <div>
                                <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">{{ __('hostystats::lang.dashboard.all_monitors') }}</h2>
                                <p class="text-sm text-gray-600 dark:text-gray-400">{{ __('hostystats::lang.dashboard.all_monitors_sub') }}</p>
                            </div>
                            <div>
                                <a class="btn btn-primary text-sm" href="{{ route('admin.hostystats.monitors.create') }}">
                                    <i class="bi bi-plus-lg"></i> {{ __('hostystats::lang.monitors.create') }}
                                </a>
                            </div>
                        </div>
                        @include('hostystats::admin.partials.monitors-table', ['monitors' => $monitors, 'activeMessage' => $activeMessage])
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
