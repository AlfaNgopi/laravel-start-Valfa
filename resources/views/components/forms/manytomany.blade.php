@props([
    'label' => '',
    'name',
    'options' => [],
    'selected' => [],
    'required' => false,
    'valueKey' => 'id',
    'labelKey' => 'name',
    'addButtonText' => null,
    'pickerTitle' => null,
    'searchPlaceholder' => 'Cari data...',
    'emptyText' => 'Belum ada data dipilih.',
    'tableHeader' => null,
    'actionHeader' => 'Aksi',
    'class' => '',
    'labelClass' => '',
])

@php
    $resolvedAddButtonText = $addButtonText ?? ('+ Tambah ' . ($label ?: 'Item'));
    $resolvedPickerTitle = $pickerTitle ?? ('Pilih ' . ($label ?: 'Item') . ' untuk Ditambahkan');
    $resolvedTableHeader = $tableHeader ?? ($label ?: 'Item');

    // Normalize options into [['id' => ..., 'name' => ...], ...]
    $normalizedOptions = [];
    $optionsLookup = [];

    foreach ($options as $key => $option) {
        if (is_array($option) || is_object($option)) {
            $optId = data_get($option, $valueKey, data_get($option, 'value', $key));
            $optName = data_get($option, $labelKey, data_get($option, 'label', (string) $optId));
        } else {
            $optId = $key;
            $optName = (string) $option;
        }

        $normalizedOptions[] = [
            'id' => $optId,
            'name' => $optName,
        ];
        $optionsLookup[(string) $optId] = $optName;
    }

    // Prefer old() input on validation error, fallback to passed $selected
    $oldValue = old($name);
    $rawSelected = !is_null($oldValue) ? $oldValue : $selected;

    if ($rawSelected instanceof \Illuminate\Support\Collection) {
        $rawSelected = $rawSelected->all();
    } elseif (!is_array($rawSelected)) {
        $rawSelected = empty($rawSelected) ? [] : [$rawSelected];
    }

    $normalizedSelected = [];
    $seenIds = [];

    foreach ($rawSelected as $key => $item) {
        if (is_array($item) || is_object($item)) {
            $itemId = data_get($item, $valueKey, data_get($item, 'value', data_get($item, 'id')));
            if ($itemId === null || $itemId === '') {
                continue;
            }
            $itemName = data_get(
                $item,
                $labelKey,
                data_get($item, 'label', $optionsLookup[(string) $itemId] ?? (string) $itemId)
            );
        } else {
            if ($item === null || $item === '') {
                continue;
            }
            $itemId = $item;
            $itemName = $optionsLookup[(string) $itemId] ?? (string) $itemId;
        }

        $idKey = (string) $itemId;
        if (isset($seenIds[$idKey])) {
            continue;
        }
        $seenIds[$idKey] = true;

        $normalizedSelected[] = [
            'id' => $itemId,
            'name' => $itemName,
        ];
    }
@endphp

@once
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
@endonce

<div
    x-data="{
        showPicker: false,
        search: '',
        inputName: @js($name),
        options: @js($normalizedOptions),
        selected: @js($normalizedSelected),
        get filteredOptions() {
            const q = this.search.trim().toLowerCase();
            if (!q) return this.options;
            return this.options.filter(opt => String(opt.name).toLowerCase().includes(q));
        },
        isSelected(id) {
            return this.selected.some(item => String(item.id) === String(id));
        },
        togglePicker() {
            this.showPicker = !this.showPicker;
            if (this.showPicker) {
                this.$nextTick(() => this.$refs.searchInput?.focus());
            }
        },
        closePicker() {
            this.showPicker = false;
            this.search = '';
        },
        pickOption(opt) {
            if (!this.isSelected(opt.id)) {
                this.selected.push({ id: opt.id, name: opt.name });
            }
        },
        removeItem(index) {
            this.selected.splice(index, 1);
        }
    }"
    {{ $attributes->merge(['class' => 'mb-2 ' . $class]) }}>
    {{-- Header --}}
    <div class="flex items-center justify-between mb-3 gap-3">
        @if ($label)
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 {{ $labelClass }}">
                {{ $label }}
                @if ($required)
                    <span class="text-red-500">*</span>
                @endif
            </label>
        @else
            <span></span>
        @endif

        <button
            type="button"
            @click.stop="togglePicker()"
            class="px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium transition-colors cursor-pointer">
            {{ $resolvedAddButtonText }}
        </button>
    </div>

    {{-- Inline Picker --}}
    <div
        x-show="showPicker"
        x-cloak
        @keydown.escape.window="closePicker()"
        @click.outside="closePicker()"
        class="mb-4 rounded-lg border border-blue-200 dark:border-blue-800 bg-white dark:bg-gray-800 shadow-lg overflow-hidden">
        <div class="flex items-center justify-between gap-3 px-4 py-2.5 bg-blue-50 dark:bg-gray-700/70 border-b border-blue-100 dark:border-gray-700">
            <span class="text-sm font-semibold text-gray-800 dark:text-gray-100">{{ $resolvedPickerTitle }}</span>
            <button
                type="button"
                @click="closePicker()"
                class="text-xs text-gray-500 hover:text-gray-800 dark:text-gray-300 dark:hover:text-white cursor-pointer">
                Tutup
            </button>
        </div>

        <div class="p-3 border-b dark:border-gray-700">
            <input
                type="text"
                x-ref="searchInput"
                x-model="search"
                placeholder="{{ $searchPlaceholder }}"
                class="w-full px-3 py-2 text-sm rounded-lg border border-gray-300 bg-gray-50 dark:bg-gray-700 dark:border-gray-600 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div class="max-h-64 overflow-y-auto divide-y dark:divide-gray-700">
            <template x-for="opt in filteredOptions" :key="'opt-' + opt.id">
                <button
                    type="button"
                    @click="pickOption(opt)"
                    :disabled="isSelected(opt.id)"
                    :class="isSelected(opt.id)
                        ? 'opacity-50 cursor-not-allowed bg-gray-50 dark:bg-gray-800 text-gray-400'
                        : 'hover:bg-gray-50 dark:hover:bg-gray-700/60 text-gray-800 dark:text-gray-100 cursor-pointer'"
                    class="w-full px-4 py-2.5 text-left flex items-center justify-between gap-4 text-sm transition-colors">
                    <span x-text="opt.name" class="font-medium"></span>
                    <span x-show="isSelected(opt.id)" class="text-xs text-gray-400">Sudah dipilih</span>
                </button>
            </template>

            <div x-show="filteredOptions.length === 0" class="px-4 py-4 text-center text-sm text-gray-500 dark:text-gray-400">
                Data tidak ditemukan.
            </div>
        </div>
    </div>

    {{-- Selected Items Table --}}
    <div class="overflow-x-auto border border-gray-200 dark:border-gray-700 rounded-lg">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 dark:bg-gray-700 text-gray-700 dark:text-gray-200">
                <tr>
                    <th class="p-3 text-left font-medium">{{ $resolvedTableHeader }}</th>
                    <th class="p-3 text-center font-medium w-24">{{ $actionHeader }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                <template x-for="(item, index) in selected" :key="'selected-' + item.id">
                    <tr class="bg-white dark:bg-gray-800">
                        <input type="hidden" :name="`${inputName}[]`" :value="item.id">
                        <td class="p-3 text-gray-800 dark:text-gray-100">
                            <span x-text="item.name"></span>
                        </td>
                        <td class="p-3 text-center whitespace-nowrap">
                            <button
                                type="button"
                                @click="removeItem(index)"
                                class="text-red-600 hover:text-red-700 dark:text-red-400 dark:hover:text-red-300 font-medium cursor-pointer">
                                Hapus
                            </button>
                        </td>
                    </tr>
                </template>
                <tr x-show="selected.length === 0">
                    <td colspan="2" class="p-5 text-center text-gray-500 dark:text-gray-400">
                        {{ $emptyText }}
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    @error($name)
        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
    @enderror
    @error($name . '.*')
        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
    @enderror
</div>
