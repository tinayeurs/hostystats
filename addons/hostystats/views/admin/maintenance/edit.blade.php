@extends('admin/layouts/admin')
@section('title', __('hostystats::lang.maintenance.title'))
@section('content')
    @php
        $__severities = __('hostystats::lang.severity');
        $__selected = array_map('intval', (array) old('monitor_ids', $selectedMonitorIds));
    @endphp
    <div class="container mx-auto">
        @include('hostystats::admin.partials.nav', ['active' => 'maintenance'])
        @include('admin/shared/alerts')

        <form method="POST" action="{{ route('admin.hostystats.maintenance.update') }}">
            @csrf
            <div class="card">
                <div class="card-heading">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">{{ __('hostystats::lang.maintenance.title') }}</h2>
                            @if ($message->isCurrentlyActive())
                                @include('hostystats::partials.status-badge', ['status' => 'maintenance'])
                            @endif
                        </div>
                        <p class="text-sm text-gray-600 dark:text-gray-400">{{ __('hostystats::lang.maintenance.subheading') }}</p>
                    </div>
                    <div class="mt-4 flex items-center gap-2 sm:mt-0">
                        <button class="btn btn-primary">{{ __('global.save') }}</button>
                    </div>
                </div>

                <h3 class="font-semibold uppercase text-sm text-gray-600 dark:text-gray-400 mt-2">{{ __('hostystats::lang.maintenance.section_config') }}</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-3 mt-4">
                        @foreach (['is_active', 'show_on_client', 'show_on_admin'] as $__field)
                            <input type="hidden" name="{{ $__field }}" value="0">
                            @include('admin/shared/checkbox', ['name' => $__field, 'value' => '1', 'label' => __('hostystats::lang.maintenance.'.$__field), 'checked' => (bool) $message->{$__field}])
                        @endforeach
                    </div>
                    <div>
                        @include('admin/shared/select', ['name' => 'severity', 'label' => __('hostystats::lang.maintenance.severity'), 'value' => $message->severity ?: 'yellow', 'options' => $__severities])
                    </div>
                </div>
            </div>

            <div class="card">
                <h3 class="font-semibold uppercase text-sm text-gray-600 dark:text-gray-400">{{ __('hostystats::lang.maintenance.section_content') }}</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        @include('admin/shared/input', ['name' => 'title', 'label' => __('hostystats::lang.maintenance.title_field'), 'value' => $message->title, 'attributes' => ['placeholder' => __('hostystats::lang.maintenance.title_placeholder')]])
                    </div>
                    <div class="md:col-span-2">
                        @include('admin/shared/textarea', ['name' => 'description', 'rows' => 4, 'label' => __('hostystats::lang.common.description'), 'value' => old('description', $message->description), 'optional' => true, 'attributes' => ['placeholder' => __('hostystats::lang.maintenance.description_placeholder')]])
                    </div>
                    <div>
                        @include('admin/shared/input', ['name' => 'starts_at', 'type' => 'datetime-local', 'label' => __('hostystats::lang.maintenance.starts_at'), 'value' => $message->starts_at?->format('Y-m-d\TH:i'), 'optional' => true])
                    </div>
                    <div>
                        @include('admin/shared/input', ['name' => 'ends_at', 'type' => 'datetime-local', 'label' => __('hostystats::lang.maintenance.ends_at'), 'value' => $message->ends_at?->format('Y-m-d\TH:i'), 'optional' => true])
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-heading">
                    <div>
                        <h3 class="font-semibold uppercase text-sm text-gray-600 dark:text-gray-400">{{ __('hostystats::lang.maintenance.section_monitors') }}</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('hostystats::lang.maintenance.section_monitors_sub') }}</p>
                    </div>
                </div>
                @error('monitor_ids.*')
                    <p class="text-sm text-red-500 mb-2">{{ $message }}</p>
                @enderror
                @forelse ($monitors->groupBy(fn ($m) => $m->category?->name ?? '-') as $__category => $__monitors)
                    <p class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400 mt-3 mb-2">{{ $__category }}</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2">
                        @foreach ($__monitors as $__monitor)
                            <label for="monitor-{{ $__monitor->id }}" class="flex items-start gap-x-3 p-3 border border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-slate-800">
                                <input type="checkbox" id="monitor-{{ $__monitor->id }}" name="monitor_ids[]" value="{{ $__monitor->id }}" @checked(in_array($__monitor->id, $__selected, true))
                                       class="shrink-0 mt-0.5 border-gray-200 rounded text-blue-600 focus:ring-blue-500 dark:bg-gray-800 dark:border-gray-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800">
                                <span class="min-w-0">
                                    <span class="block text-sm font-semibold text-gray-800 dark:text-gray-200 truncate">{{ $__monitor->name }}</span>
                                    <span class="block font-mono text-xs text-gray-500 dark:text-gray-400 truncate">{{ $__monitor->target }}</span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                @empty
                    <p class="text-sm text-gray-800 dark:text-gray-400">{{ __('global.no_results') }}</p>
                @endforelse
            </div>
        </form>
    </div>
@endsection
