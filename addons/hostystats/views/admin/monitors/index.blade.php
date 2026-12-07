@extends('admin/layouts/admin')
@section('title', __('hostystats::lang.monitors.title'))
@section('content')
    <div class="container mx-auto">
        @include('hostystats::admin.partials.nav', ['active' => 'monitors'])
        @include('admin/shared/alerts')
        <div class="flex flex-col">
            <div class="-m-1.5 overflow-x-auto">
                <div class="p-1.5 min-w-full inline-block align-middle">
                    <div class="card">
                        <div class="card-heading">
                            <div>
                                <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">{{ __('hostystats::lang.monitors.title') }}</h2>
                                <p class="text-sm text-gray-600 dark:text-gray-400">{{ __('hostystats::lang.monitors.subheading') }}</p>
                            </div>
                            <div>
                                <a class="btn btn-primary text-sm" href="{{ route('admin.hostystats.monitors.create') }}">
                                    <i class="bi bi-plus-lg"></i> {{ __('admin.create') }}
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
