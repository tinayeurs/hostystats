@extends('admin/layouts/admin')
@section('title', $category->exists ? __('hostystats::lang.categories.edit') : __('hostystats::lang.categories.create'))
@section('content')
    <div class="container mx-auto">
        @include('hostystats::admin.partials.nav', ['active' => 'categories'])
        @include('admin/shared/alerts')
        <form method="POST" action="{{ $category->exists ? route('admin.hostystats.categories.update', $category) : route('admin.hostystats.categories.store') }}">
            @csrf
            @if ($category->exists)
                @method('PUT')
            @endif
            <div class="card">
                <div class="card-heading">
                    <div>
                        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">
                            {{ $category->exists ? __('hostystats::lang.categories.edit') : __('hostystats::lang.categories.create') }}
                        </h2>
                        <p class="text-sm text-gray-600 dark:text-gray-400">{{ __('hostystats::lang.categories.form_subheading') }}</p>
                    </div>
                    <div class="mt-4 flex items-center gap-2 sm:mt-0">
                        <a href="{{ route('admin.hostystats.categories.index') }}" class="btn btn-secondary">{{ __('global.back') }}</a>
                        <button class="btn btn-primary">{{ $category->exists ? __('global.save') : __('admin.create') }}</button>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="md:col-span-2">
                        @include('admin/shared/input', ['name' => 'name', 'label' => __('hostystats::lang.common.name'), 'value' => $category->name, 'help' => __('hostystats::lang.categories.name_help')])
                    </div>
                    <div>
                        @include('admin/shared/input', ['name' => 'position', 'type' => 'number', 'min' => 0, 'label' => __('hostystats::lang.common.position'), 'value' => $category->position ?? 0, 'help' => __('hostystats::lang.categories.position_help')])
                    </div>
                    <div class="md:col-span-3">
                        @include('admin/shared/textarea', ['name' => 'description', 'label' => __('hostystats::lang.common.description'), 'value' => old('description', $category->description), 'optional' => true, 'help' => __('hostystats::lang.categories.description_help')])
                    </div>
                    <div class="md:col-span-3">
                        <input type="hidden" name="is_active" value="0">
                        @include('admin/shared/checkbox', ['name' => 'is_active', 'value' => '1', 'label' => __('hostystats::lang.categories.is_active'), 'checked' => (bool) old('is_active', $category->exists ? $category->is_active : true)])
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
