{{-- Tableau des sondes, partagé entre le dashboard et la liste. Params : $monitors, $activeMessage (nullable) --}}
<div class="border rounded-lg overflow-x-auto dark:border-gray-700">
    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
        <thead>
        <tr>
            @foreach (['common.name', 'common.category', 'common.target', 'common.status', 'common.last_check'] as $__col)
                <th scope="col" class="px-6 py-3 text-start">
                    <span class="text-xs font-semibold uppercase tracking-wide text-gray-800 dark:text-gray-200">{{ __('hostystats::lang.'.$__col) }}</span>
                </th>
            @endforeach
            <th scope="col" class="px-6 py-3 text-end">
                <span class="text-xs font-semibold uppercase tracking-wide text-gray-800 dark:text-gray-200">{{ __('global.actions') }}</span>
            </th>
        </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
        @forelse ($monitors as $monitor)
            @php
                $__status = $monitor->effectiveStatus($activeMessage);
                $__meta = array_filter([
                    $monitor->last_response_time_ms ? $monitor->last_response_time_ms.' ms' : null,
                    $monitor->last_http_code ? 'HTTP '.$monitor->last_http_code : null,
                ]);
            @endphp
            <tr class="bg-white hover:bg-gray-50 dark:bg-slate-900 dark:hover:bg-slate-800">
                <td class="px-6 py-3">
                    <a href="{{ route('admin.hostystats.monitors.show', $monitor) }}" class="block text-sm font-semibold text-gray-800 hover:text-primary dark:text-gray-200">{{ $monitor->name }}</a>
                    <span class="flex flex-wrap items-center gap-1 mt-1">
                        <span class="py-0.5 px-1.5 inline-flex text-xs font-medium rounded bg-gray-100 text-gray-800 dark:bg-slate-700 dark:text-gray-300">{{ strtoupper($monitor->type) }}</span>
                        @unless ($monitor->is_active)
                            <x-badge-state state="disabled" />
                        @endunless
                        @if ($monitor->forced_status)
                            <span class="py-0.5 px-1.5 inline-flex text-xs font-medium rounded bg-gray-100 text-gray-800 dark:bg-slate-700 dark:text-gray-300">{{ __('hostystats::lang.dashboard.forced') }}</span>
                        @endif
                    </span>
                </td>
                <td class="px-6 py-3 whitespace-nowrap text-sm text-gray-600 dark:text-gray-400">{{ $monitor->category?->name ?? '-' }}</td>
                <td class="px-6 py-3">
                    <span class="font-mono text-xs text-gray-600 dark:text-gray-400 break-all">{{ $monitor->target }}</span>
                </td>
                <td class="px-6 py-3 whitespace-nowrap">
                    @include('hostystats::partials.status-badge', ['status' => $__status])
                    @if (count($__meta))
                        <span class="block text-xs text-gray-500 dark:text-gray-400 mt-1">{{ implode(' • ', $__meta) }}</span>
                    @endif
                </td>
                <td class="px-6 py-3 whitespace-nowrap text-sm text-gray-600 dark:text-gray-400">
                    @if ($monitor->last_checked_at)
                        <span title="{{ $monitor->last_checked_at->format('d/m/Y H:i:s') }}">{{ $monitor->last_checked_at->diffForHumans() }}</span>
                    @else
                        {{ __('hostystats::lang.common.never') }}
                    @endif
                </td>
                <td class="px-6 py-3 whitespace-nowrap text-end">
                    <a href="{{ route('admin.hostystats.monitors.show', $monitor) }}" class="btn-action-with-icon">
                        <i class="bi bi-eye-fill"></i> {{ __('global.show') }}
                    </a>
                    <a href="{{ route('admin.hostystats.monitors.edit', $monitor) }}" class="btn-action-with-icon">
                        <i class="bi bi-pencil"></i> {{ __('global.edit') }}
                    </a>
                    <form method="POST" action="{{ route('admin.hostystats.monitors.destroy', $monitor) }}" class="inline" onsubmit="return confirmation();">
                        @csrf
                        @method('DELETE')
                        <button class="btn-action-with-icon btn-action-danger">
                            <i class="bi bi-trash"></i> {{ __('global.delete') }}
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr class="bg-white dark:bg-slate-900">
                <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-800 dark:text-gray-400">{{ __('global.no_results') }}</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>
