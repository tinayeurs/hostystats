{{-- Barre d'historique sur 60 minutes. Params : $slots (array de ['minute' => Carbon, 'status' => string]) --}}
@php
    // Couleurs en style inline : la barre reste correcte même si l'addon n'a pas été compilé avec Tailwind.
    $__colors = ['ok' => '#14b8a6', 'degraded' => '#eab308', 'maintenance' => '#3b82f6', 'down' => '#ef4444'];
    $__total = count($slots);
    $__up = collect($slots)->where('status', '!=', 'down')->count();
    $__uptime = $__total ? round($__up / $__total * 100, 2) : null;
@endphp
<div>
    <div class="flex items-center justify-between mb-2">
        <span class="text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">{{ __('hostystats::lang.common.uptime_1h') }}</span>
        @if ($__uptime !== null)
            <span class="text-sm font-semibold text-gray-800 dark:text-gray-200">{{ rtrim(rtrim(number_format($__uptime, 2, ',', ''), '0'), ',') }}%</span>
        @endif
    </div>
    <div class="flex items-stretch h-8" style="gap: 2px">
        @foreach ($slots as $slot)
            <div class="flex-1 rounded"
                 style="background-color: {{ $__colors[$slot['status']] ?? '#9ca3af' }}"
                 title="{{ $slot['minute']->format('H:i') }} • {{ __('hostystats::lang.status.'.(in_array($slot['status'], \App\Addons\HostyStats\Models\Monitor::STATUSES, true) ? $slot['status'] : 'unknown')) }}"></div>
        @endforeach
    </div>
    <div class="flex items-center justify-between text-xs text-gray-500 dark:text-gray-400 mt-2">
        <span>{{ __('hostystats::lang.common.one_hour_ago') }}</span>
        <span>{{ __('hostystats::lang.common.now') }}</span>
    </div>
</div>
