{{-- Navigation interne de l'addon. Param : $active (dashboard|monitors|categories|maintenance) --}}
@php
    $__items = [
        'dashboard' => ['admin.hostystats.dashboard', 'bi-speedometer2'],
        'monitors' => ['admin.hostystats.monitors.index', 'bi-broadcast'],
        'categories' => ['admin.hostystats.categories.index', 'bi-folder2-open'],
        'maintenance' => ['admin.hostystats.maintenance', 'bi-tools'],
    ];
@endphp
<nav class="flex flex-wrap items-center gap-2 mb-4">
    @foreach ($__items as $__key => [$__route, $__icon])
        <a href="{{ route($__route) }}"
           @class([
               'py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border shadow-sm',
               'bg-primary text-white border-transparent' => $active === $__key,
               'bg-white text-gray-800 border-gray-200 hover:bg-gray-50 dark:bg-slate-900 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-slate-800' => $active !== $__key,
           ])>
            <i class="bi {{ $__icon }}"></i> {{ __('hostystats::lang.nav.'.$__key) }}
        </a>
    @endforeach
    <a href="{{ route('hostystats.status') }}" target="_blank"
       class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border shadow-sm bg-white text-gray-800 border-gray-200 hover:bg-gray-50 dark:bg-slate-900 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-slate-800 sm:ms-auto">
        <i class="bi bi-box-arrow-up-right"></i> {{ __('hostystats::lang.nav.status_page') }}
    </a>
</nav>
