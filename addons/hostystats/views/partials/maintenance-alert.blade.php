{{-- Bandeau du message de maintenance. Params : $message, $affectedCount, $editUrl (optionnel) --}}
@php
    $__severity = match ($message->severity) {
        'red' => 'text-red-700 bg-red-100 dark:bg-red-800/30 dark:text-red-500',
        'orange' => 'text-orange-800 bg-orange-100 dark:bg-orange-800/30 dark:text-orange-400',
        default => 'text-yellow-800 bg-yellow-100 dark:bg-yellow-800/30 dark:text-yellow-500',
    };
@endphp
<div class="rounded-lg p-4 mb-4 {{ $__severity }}" role="alert">
    <div class="flex gap-x-3">
        <i class="bi bi-tools text-lg leading-none mt-0.5"></i>
        <div class="grow min-w-0">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h3 class="font-semibold">{{ $message->title }}</h3>
                @isset($editUrl)
                    <a href="{{ $editUrl }}" class="text-sm font-medium underline">{{ __('global.edit') }}</a>
                @endisset
            </div>
            @if ($message->description)
                <p class="text-sm mt-1" style="white-space: pre-line">{{ $message->description }}</p>
            @endif
            <p class="text-xs mt-2 opacity-80">
                @if ($message->starts_at)
                    {{ __('hostystats::lang.maintenance.starts', ['date' => $message->starts_at->format('d/m/Y H:i')]) }} •
                @endif
                @if ($message->ends_at)
                    {{ __('hostystats::lang.maintenance.ends', ['date' => $message->ends_at->format('d/m/Y H:i')]) }} •
                @endif
                {{ $affectedCount ? __('hostystats::lang.maintenance.scope_monitors', ['count' => $affectedCount]) : __('hostystats::lang.maintenance.scope_global') }}
            </p>
        </div>
    </div>
</div>
