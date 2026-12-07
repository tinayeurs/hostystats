{{-- Badge de statut, mêmes couleurs que <x-badge-state> de ClientXCMS. Params : $status, $class (optionnel) --}}
@php
    $__badge = match ($status) {
        'ok' => ['bg-teal-100 text-teal-800 dark:bg-teal-500/10 dark:text-teal-500', 'bi-check-circle-fill'],
        'degraded' => ['bg-yellow-100 text-yellow-800 dark:bg-yellow-800/30 dark:text-yellow-500', 'bi-exclamation-triangle-fill'],
        'maintenance' => ['bg-blue-100 text-blue-800 dark:bg-blue-500/10 dark:text-blue-500', 'bi-tools'],
        'down' => ['bg-red-100 text-red-800 dark:bg-red-500/10 dark:text-red-500', 'bi-x-circle-fill'],
        default => ['bg-gray-100 text-gray-800 dark:bg-slate-500/20 dark:text-slate-400', 'bi-question-circle-fill'],
    };
    $__label = in_array($status, \App\Addons\HostyStats\Models\Monitor::STATUSES, true) ? $status : 'unknown';
@endphp
<span class="py-1 px-2 inline-flex items-center gap-x-1 text-xs font-medium rounded-full whitespace-nowrap {{ $__badge[0] }} {{ $class ?? '' }}">
    <i class="bi {{ $__badge[1] }}"></i>
    {{ __('hostystats::lang.status.'.$__label) }}
</span>
