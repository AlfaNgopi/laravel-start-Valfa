@php
    $routePrefix = $tablename ?? ($table ?? '');
@endphp

<x-layouts.app>
    <div class="mb-6 flex items-center text-sm">
        <a href="{{ route('dashboard') }}"
            class="text-blue-600 dark:text-blue-400 hover:underline">{{ __('Dashboard') }}</a>
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mx-2 text-gray-400" fill="none" viewBox="0 0 24 24"
            stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
        <a href="{{ route($routePrefix . '.index') }}"
            class="text-blue-600 dark:text-blue-400 hover:underline">{{ $title }}</a>
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mx-2 text-gray-400" fill="none" viewBox="0 0 24 24"
            stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
        <span class="text-gray-500 dark:text-gray-400">{{ __('View') }}</span>
    </div>

    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">View {{ $title }}</h1>
            <p class="text-gray-600 dark:text-gray-400 mt-1">{{ $title }} details</p>
        </div>
        <div class="flex gap-2">
            @if(auth()->user()->hasPermission('edit-' . $routePrefix))
            <a href="{{ route($routePrefix . '.edit', $data) }}">
                <x-button type="primary">{{ __('Edit') }}</x-button>
            </a>
            @endif
            <a href="{{ route($routePrefix . '.index') }}">
                <x-button type="secondary">{{ __('Back') }}</x-button>
            </a>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
        <div class="p-6">
            <div class="max-w-2xl">
                @foreach($columns as $column)
                    @php
                        $showInPage = $column['inShowPage'] ?? true;
                        $colLabel = $column['label'] ?? ($column['title'] ?? ucfirst($column['name']));
                        $displayKey = $column['display_value'] ?? ($column['value'] ?? $column['name']);
                    @endphp

                    @if($column['type'] === 'password' || !$showInPage)
                        @continue
                    @endif

                    @if(in_array($column['type'], ['has-many', 'hasmany']))
                        @php
                            $rawItems = data_get($data, $displayKey, data_get($data, $column['data'] ?? $column['name'], []));
                            if ($rawItems instanceof \Illuminate\Support\Collection) {
                                $rawItems = $rawItems->all();
                            } elseif (!is_array($rawItems)) {
                                $rawItems = empty($rawItems) ? [] : [$rawItems];
                            }

                            $labelKey = $column['option_label'] ?? 'name';
                            $optionsMap = $column['options'] ?? [];
                            $resolvedLabels = [];

                            foreach ($rawItems as $item) {
                                if (is_array($item) || is_object($item)) {
                                    $itemLabel = data_get($item, $labelKey, data_get($item, 'label', data_get($item, 'title', data_get($item, 'id'))));
                                    if ($itemLabel !== null && $itemLabel !== '') {
                                        $resolvedLabels[] = $itemLabel;
                                    }
                                } elseif ($item !== null && $item !== '') {
                                    $resolvedLabels[] = $optionsMap[$item] ?? (string) $item;
                                }
                            }
                        @endphp
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                {{ $colLabel }}
                            </label>
                            @if(count($resolvedLabels) > 0)
                                <div class="flex flex-wrap gap-2">
                                    @foreach($resolvedLabels as $itemLabel)
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800 dark:bg-blue-900/50 dark:text-blue-300">
                                            {{ $itemLabel }}
                                        </span>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-sm text-gray-500 dark:text-gray-400">-</div>
                            @endif
                        </div>

                    @else
                        @php
                            $displayValue = data_get($data, $displayKey);
                            if (is_bool($displayValue)) {
                                $displayValue = $displayValue ? 'Yes' : 'No';
                            } elseif (is_array($displayValue)) {
                                $displayValue = implode(', ', $displayValue);
                            }
                        @endphp
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                {{ $colLabel }}
                            </label>
                            <div class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                                {{ $displayValue ?? '-' }}
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
</x-layouts.app>
