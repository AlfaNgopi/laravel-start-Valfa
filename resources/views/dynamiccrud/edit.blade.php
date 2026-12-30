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
            class="text-blue-600 dark:text-blue-400 hover:underline">{{ $title ?? __('Data') }}</a>
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mx-2 text-gray-400" fill="none" viewBox="0 0 24 24"
            stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
        <span class="text-gray-500 dark:text-gray-400">{{ __('Edit') }}</span>
    </div>

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Edit {{ $title }}</h1>
        <p class="text-gray-600 dark:text-gray-400 mt-1">Update {{ $title }} details</p>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
        @if ($errors->any())
        <div class="bg-red-50 dark:bg-red-900 text-red-700 dark:text-red-300 p-4">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <div class="p-6">
            <form action="{{ route($routePrefix . '.update', $data) }}" method="POST" class="max-w-2xl">
                @csrf
                @method('PUT')

                @foreach($columns as $column)
                    @php
                        $showInForm = $column['inEditForm'] ?? ($column['inform'] ?? true);
                        $colName = $column['name'];
                        $colLabel = $column['label'] ?? ($column['title'] ?? ucfirst($colName));
                        $colRequired = $column['required'] ?? false;
                    @endphp

                    @if(!$showInForm)
                        @continue
                    @endif

                    @if($column['type'] === 'string')
                        <div class="mb-4">
                            <x-forms.input :label="$colLabel" :name="$colName" type="text" :value="old($colName, data_get($data, $colName))" :required="$colRequired" />
                        </div>

                    @elseif(in_array($column['type'], ['text', 'textarea']))
                        <div class="mb-4">
                            <x-forms.textarea :label="$colLabel" :name="$colName" :value="old($colName, data_get($data, $colName))" :rows="$column['rows'] ?? 3" :required="$colRequired" />
                        </div>

                    @elseif($column['type'] === 'email')
                        <div class="mb-4">
                            <x-forms.input :label="$colLabel" :name="$colName" type="email" :value="old($colName, data_get($data, $colName))" :required="$colRequired" />
                        </div>

                    @elseif($column['type'] === 'date')
                        <div class="mb-4">
                            <x-forms.input :label="$colLabel" :name="$colName" type="date" :value="old($colName, data_get($data, $colName))" :required="$colRequired" />
                        </div>

                    @elseif($column['type'] === 'password')
                        <div class="mb-4">
                            <x-forms.input label="Password" name="password" type="password" />
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ __('Leave blank to keep current password') }}</p>
                        </div>

                        <div class="mb-6">
                            <x-forms.input label="Confirm Password" name="password_confirmation" type="password" />
                        </div>

                    @elseif($column['type'] === 'number')
                        <div class="mb-4">
                            <x-forms.input :label="$colLabel" :name="$colName" type="number" step="0.01" :value="old($colName, data_get($data, $colName))" :required="$colRequired" />
                        </div>

                    @elseif($column['type'] === 'checkbox')
                        <div class="mb-4">
                            <input type="hidden" name="{{ $colName }}" value="0">
                            <x-forms.checkbox :label="$colLabel" :name="$colName" value="1" :checked="(bool) old($colName, data_get($data, $colName))" />
                        </div>

                    @elseif(in_array($column['type'], ['select', 'enum']))
                        @php
                            $rawOptions = $column['options'] ?? [];
                            $isList = is_array($rawOptions) && array_is_list($rawOptions);
                            $currentVal = old($colName, data_get($data, $colName));
                        @endphp
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                {{ $colLabel }}
                            </label>

                            <select
                                name="{{ $colName }}"
                                @if($colRequired) required @endif
                                class="block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm p-2">
                                <option value="">{{ __('Select ' . $colLabel) }}</option>
                                @foreach($rawOptions as $key => $option)
                                    @php
                                        if (is_array($option)) {
                                            $optVal = $option['value'] ?? $key;
                                            $optLbl = $option['label'] ?? $optVal;
                                        } elseif ($isList) {
                                            $optVal = $option;
                                            $optLbl = $option;
                                        } else {
                                            $optVal = $key;
                                            $optLbl = $option;
                                        }
                                    @endphp
                                    <option value="{{ $optVal }}" {{ (string) $currentVal === (string) $optVal ? 'selected' : '' }}>
                                        {{ $optLbl }}
                                    </option>
                                @endforeach
                            </select>

                            @error($colName)
                                <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                    @elseif(in_array($column['type'], ['many-to-many', 'manytomany']))
                        @php
                            $selectedItems = data_get($data, $column['data'] ?? $colName, []);
                        @endphp
                        <div class="mb-4">
                            <x-forms.manytomany
                                :label="$colLabel"
                                :name="$colName"
                                :options="$column['options'] ?? []"
                                :selected="$selectedItems"
                                :required="$colRequired"
                                :value-key="$column['option_value'] ?? 'id'"
                                :label-key="$column['option_label'] ?? 'name'"
                                :add-button-text="$column['add_button_text'] ?? null"
                                :picker-title="$column['picker_title'] ?? null"
                                :search-placeholder="$column['search_placeholder'] ?? 'Cari data...'"
                                :empty-text="$column['empty_text'] ?? 'Belum ada data dipilih.'"
                            />
                        </div>
                    @endif
                @endforeach

                <div class="flex gap-3">
                    <x-button type="primary">{{ __('Update') }}</x-button>
                    <a href="{{ route($routePrefix . '.index') }}" class="text-white font-medium py-2 px-4 rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 transition-colors flex items-center justify-center cursor-pointer bg-gray-600 hover:bg-gray-700 focus:ring-gray-500 dark:bg-gray-500 dark:hover:bg-gray-600">
                        {{ __('Batal') }}
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
