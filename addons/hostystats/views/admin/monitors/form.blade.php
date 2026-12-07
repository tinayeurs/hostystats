@extends('admin/layouts/admin')
@section('title', $monitor->exists ? __('hostystats::lang.monitors.edit') : __('hostystats::lang.monitors.create'))
@section('content')
    @php
        $__statuses = ['' => __('hostystats::lang.common.none')];
        foreach (\App\Addons\HostyStats\Models\Monitor::STATUSES as $__s) {
            $__statuses[$__s] = __('hostystats::lang.status.'.$__s);
        }
    @endphp
    <div class="container mx-auto">
        @include('hostystats::admin.partials.nav', ['active' => 'monitors'])
        @include('admin/shared/alerts')

        @if ($categories->isEmpty())
            <div class="alert text-yellow-800 bg-yellow-100 mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill"></i>
                {{ __('hostystats::lang.monitors.no_category') }}
                <a href="{{ route('admin.hostystats.categories.create') }}" class="underline font-medium">{{ __('hostystats::lang.categories.create') }}</a>
            </div>
        @endif

        <form method="POST" action="{{ $monitor->exists ? route('admin.hostystats.monitors.update', $monitor) : route('admin.hostystats.monitors.store') }}">
            @csrf
            @if ($monitor->exists)
                @method('PUT')
            @endif

            <div class="card">
                <div class="card-heading">
                    <div>
                        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">
                            {{ $monitor->exists ? __('hostystats::lang.monitors.edit') : __('hostystats::lang.monitors.create') }}
                        </h2>
                        <p class="text-sm text-gray-600 dark:text-gray-400">{{ __('hostystats::lang.monitors.form_subheading') }}</p>
                    </div>
                    <div class="mt-4 flex items-center gap-2 sm:mt-0">
                        <a href="{{ $monitor->exists ? route('admin.hostystats.monitors.show', $monitor) : route('admin.hostystats.monitors.index') }}" class="btn btn-secondary">{{ __('global.back') }}</a>
                        <button class="btn btn-primary">{{ $monitor->exists ? __('global.save') : __('admin.create') }}</button>
                    </div>
                </div>

                <h3 class="font-semibold uppercase text-sm text-gray-600 dark:text-gray-400 mt-2">{{ __('hostystats::lang.monitors.section_general') }}</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="md:col-span-2">
                        @include('admin/shared/input', ['name' => 'name', 'label' => __('hostystats::lang.common.name'), 'value' => $monitor->name])
                    </div>
                    <div>
                        @include('admin/shared/select', ['name' => 'category_id', 'label' => __('hostystats::lang.common.category'), 'value' => $monitor->category_id, 'options' => $categories->pluck('name', 'id')->all()])
                    </div>
                    <div class="md:col-span-3">
                        @include('admin/shared/textarea', ['name' => 'description', 'label' => __('hostystats::lang.common.description'), 'value' => old('description', $monitor->description), 'optional' => true])
                    </div>
                </div>
            </div>

            <div class="card">
                <h3 class="font-semibold uppercase text-sm text-gray-600 dark:text-gray-400">{{ __('hostystats::lang.monitors.section_check') }}</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        @include('admin/shared/select', ['name' => 'type', 'label' => __('hostystats::lang.common.type'), 'value' => $monitor->type ?: 'http', 'options' => __('hostystats::lang.types')])
                    </div>
                    <div>
                        @include('admin/shared/input', ['name' => 'target', 'label' => __('hostystats::lang.common.target'), 'value' => $monitor->target, 'help' => __('hostystats::lang.monitors.target_help'), 'attributes' => ['placeholder' => __('hostystats::lang.monitors.target_placeholder')]])
                    </div>
                    <div>
                        @include('admin/shared/input', ['name' => 'expected_http_code', 'type' => 'number', 'label' => __('hostystats::lang.monitors.expected_http_code'), 'value' => $monitor->expected_http_code, 'optional' => true, 'help' => __('hostystats::lang.monitors.expected_http_code_help'), 'attributes' => ['placeholder' => '200']])
                    </div>
                </div>
            </div>

            <div class="card">
                <h3 class="font-semibold uppercase text-sm text-gray-600 dark:text-gray-400">{{ __('hostystats::lang.monitors.section_thresholds') }}</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div>
                        @include('admin/shared/input', ['name' => 'degraded_threshold_ms', 'type' => 'number', 'min' => 1, 'label' => __('hostystats::lang.monitors.degraded_threshold_ms'), 'value' => $monitor->degraded_threshold_ms ?? 800, 'help' => __('hostystats::lang.monitors.degraded_threshold_help')])
                    </div>
                    <div>
                        @include('admin/shared/input', ['name' => 'timeout_ms', 'type' => 'number', 'min' => 250, 'label' => __('hostystats::lang.monitors.timeout_ms'), 'value' => $monitor->timeout_ms ?? 3000])
                    </div>
                    <div>
                        @include('admin/shared/input', ['name' => 'interval_sec', 'type' => 'number', 'min' => 10, 'label' => __('hostystats::lang.monitors.interval_sec'), 'value' => $monitor->interval_sec ?? 60, 'help' => __('hostystats::lang.monitors.interval_help')])
                    </div>
                    <div>
                        @include('admin/shared/input', ['name' => 'position', 'type' => 'number', 'min' => 0, 'label' => __('hostystats::lang.common.position'), 'value' => $monitor->position ?? 0, 'help' => __('hostystats::lang.monitors.position_help')])
                    </div>
                </div>
            </div>

            <div class="card">
                <h3 class="font-semibold uppercase text-sm text-gray-600 dark:text-gray-400">{{ __('hostystats::lang.monitors.section_state') }}</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:items-end">
                    <div>
                        @include('admin/shared/select', ['name' => 'forced_status', 'label' => __('hostystats::lang.monitors.forced_status'), 'value' => $monitor->forced_status ?? '', 'options' => $__statuses, 'help' => __('hostystats::lang.monitors.forced_status_help')])
                    </div>
                    <div class="pb-3">
                        <input type="hidden" name="is_active" value="0">
                        @include('admin/shared/checkbox', ['name' => 'is_active', 'value' => '1', 'label' => __('hostystats::lang.monitors.is_active'), 'checked' => (bool) old('is_active', $monitor->exists ? $monitor->is_active : true)])
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
