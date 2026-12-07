@extends('admin/layouts/admin')
@section('title', __('hostystats::lang.categories.title'))
@section('content')
    <div class="container mx-auto">
        @include('hostystats::admin.partials.nav', ['active' => 'categories'])
        @include('admin/shared/alerts')
        <div class="flex flex-col">
            <div class="-m-1.5 overflow-x-auto">
                <div class="p-1.5 min-w-full inline-block align-middle">
                    <div class="card">
                        <div class="card-heading">
                            <div>
                                <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">{{ __('hostystats::lang.categories.title') }}</h2>
                                <p class="text-sm text-gray-600 dark:text-gray-400">{{ __('hostystats::lang.categories.subheading') }}</p>
                            </div>
                            <div>
                                <a class="btn btn-primary text-sm" href="{{ route('admin.hostystats.categories.create') }}">
                                    <i class="bi bi-plus-lg"></i> {{ __('admin.create') }}
                                </a>
                            </div>
                        </div>
                        <div class="border rounded-lg overflow-x-auto dark:border-gray-700">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead>
                                <tr>
                                    @foreach (['common.position', 'common.name', 'nav.monitors', 'common.active'] as $__col)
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
                                @forelse ($categories as $category)
                                    <tr class="bg-white hover:bg-gray-50 dark:bg-slate-900 dark:hover:bg-slate-800">
                                        <td class="px-6 py-3 whitespace-nowrap text-sm text-gray-600 dark:text-gray-400">{{ $category->position }}</td>
                                        <td class="px-6 py-3">
                                            <span class="block text-sm font-semibold text-gray-800 dark:text-gray-200">{{ $category->name }}</span>
                                            @if ($category->description)
                                                <span class="block text-sm text-gray-500 dark:text-gray-400">{{ \Illuminate\Support\Str::limit($category->description, 80) }}</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-3 whitespace-nowrap text-sm text-gray-600 dark:text-gray-400">{{ $category->monitors_count }}</td>
                                        <td class="px-6 py-3 whitespace-nowrap">
                                            <x-badge-state state="{{ $category->is_active ? 'yes' : 'no' }}" />
                                        </td>
                                        <td class="px-6 py-3 whitespace-nowrap text-end">
                                            <a href="{{ route('admin.hostystats.categories.edit', $category) }}" class="btn-action-with-icon">
                                                <i class="bi bi-pencil"></i> {{ __('global.edit') }}
                                            </a>
                                            <form method="POST" action="{{ route('admin.hostystats.categories.destroy', $category) }}" class="inline" onsubmit="return confirmation();">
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
                                        <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-800 dark:text-gray-400">{{ __('global.no_results') }}</td>
                                    </tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
