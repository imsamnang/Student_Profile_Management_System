@php
    /** @var array<int,array<string,mixed>> $fields */
    /** @var string $route */
    /** @var string $mode */
    /** @var string $resourceLabel */
    /** @var \Illuminate\Database\Eloquent\Model|null $record */
    $record ??= null;
    $action = $mode === 'edit' ? route($route.'.update', $record->getKey()) : route($route.'.store');
    $hasFiles = collect($fields)->contains(fn ($f) => ($f['type'] ?? null) === 'file');
@endphp

<div class="card">
    <div class="card-body">
        <h5 class="card-title mb-4">
            {{ $mode === 'edit' ? __('admin.common.edit') : __('admin.common.create') }} — {{ $resourceLabel }}
        </h5>

        <form method="POST" action="{{ $action }}" @if($hasFiles) enctype="multipart/form-data" @endif>
            @csrf
            @if($mode === 'edit') @method('PUT') @endif

            <div class="row g-3">
                @foreach($fields as $field)
                    @php
                        $name        = $field['name'];
                        $label       = $field['label'] ?? \Illuminate\Support\Str::title(str_replace('_', ' ', $name));
                        $type        = $field['type'] ?? 'text';
                        $col         = $field['col'] ?? 'col-md-6';
                        $required    = !empty($field['required']);
                        $placeholder = $field['placeholder'] ?? '';
                        $value       = old($name, $record?->{$name});
                        $options     = $field['options'] ?? [];
                        $help        = $field['help'] ?? null;
                        $multiple    = !empty($field['multiple']);
                    @endphp

                    @if($type === 'hr')
                        <div class="col-12"><hr></div>
                        @continue
                    @endif

                    <div class="{{ $col }}">
                        <label class="form-label @if($required) required-asterisk @endif" for="field-{{ $name }}">{{ $label }}</label>

                        @switch($type)
                            @case('textarea')
                                <textarea
                                    id="field-{{ $name }}"
                                    name="{{ $name }}"
                                    class="form-control @error($name) is-invalid @enderror"
                                    rows="{{ $field['rows'] ?? 3 }}"
                                    placeholder="{{ $placeholder }}"
                                >{{ $value }}</textarea>
                                @break

                            @case('select')
                                <select
                                    id="field-{{ $name }}"
                                    name="{{ $name }}@if($multiple)[]@endif"
                                    class="form-control spms-select @error($name) is-invalid @enderror"
                                    @if($multiple) multiple data-multiple="1" @endif
                                    @if($field['create'] ?? false) data-create="1" @endif
                                    @if(!empty($field['ajax'])) data-ajax="{{ $field['ajax'] }}" @endif
                                    data-placeholder="{{ $placeholder ?: __('admin.common.select') }}"
                                >
                                    @if(!$required && !$multiple)
                                        <option value="">{{ $placeholder ?: __('admin.common.select') }}</option>
                                    @endif
                                    @foreach($options as $optValue => $optLabel)
                                        @php
                                            $isSelected = is_array($value)
                                                ? in_array($optValue, $value)
                                                : (string) $value === (string) $optValue;
                                        @endphp
                                        <option value="{{ $optValue }}" @if($isSelected) selected @endif>{{ $optLabel }}</option>
                                    @endforeach
                                </select>
                                @break

                            @case('date')
                            @case('datetime')
                            @case('time')
                                <input
                                    type="text"
                                    id="field-{{ $name }}"
                                    name="{{ $name }}"
                                    value="{{ $value }}"
                                    class="form-control spms-flatpickr @error($name) is-invalid @enderror"
                                    data-mode="{{ $type }}"
                                    placeholder="{{ $placeholder }}"
                                >
                                @break

                            @case('number')
                                <input
                                    type="number"
                                    id="field-{{ $name }}"
                                    name="{{ $name }}"
                                    value="{{ $value }}"
                                    step="{{ $field['step'] ?? 'any' }}"
                                    class="form-control @error($name) is-invalid @enderror"
                                    placeholder="{{ $placeholder }}"
                                >
                                @break

                            @case('checkbox')
                                <div class="form-check form-switch">
                                    <input type="hidden" name="{{ $name }}" value="0">
                                    <input
                                        type="checkbox"
                                        id="field-{{ $name }}"
                                        name="{{ $name }}"
                                        value="1"
                                        class="form-check-input"
                                        @if($value) checked @endif
                                    >
                                    <label class="form-check-label" for="field-{{ $name }}">{{ $label }}</label>
                                </div>
                                @break

                            @case('file')
                                <input
                                    type="file"
                                    id="field-{{ $name }}"
                                    name="{{ $name }}"
                                    class="form-control @error($name) is-invalid @enderror"
                                    accept="{{ $field['accept'] ?? '' }}"
                                >
                                @if($mode === 'edit' && $value)
                                    <small class="text-muted">Current: <a href="{{ asset('storage/'.$value) }}" target="_blank">{{ basename($value) }}</a></small>
                                @endif
                                @break

                            @case('password')
                                <input
                                    type="password"
                                    id="field-{{ $name }}"
                                    name="{{ $name }}"
                                    value=""
                                    class="form-control @error($name) is-invalid @enderror"
                                    placeholder="{{ $placeholder }}"
                                    autocomplete="new-password"
                                >
                                @break

                            @default
                                <input
                                    type="{{ $type }}"
                                    id="field-{{ $name }}"
                                    name="{{ $name }}"
                                    value="{{ $value }}"
                                    class="form-control @error($name) is-invalid @enderror"
                                    placeholder="{{ $placeholder }}"
                                >
                        @endswitch

                        @if($help)
                            <small class="form-text text-muted">{{ $help }}</small>
                        @endif

                        @error($name)
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                @endforeach
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bx bx-save me-1"></i>
                    <span data-i18n="common.save">{{ __('admin.common.save') }}</span>
                </button>
                <a href="{{ route($route.'.index') }}" class="btn btn-light">
                    <span data-i18n="common.cancel">{{ __('admin.common.cancel') }}</span>
                </a>
            </div>
        </form>
    </div>
</div>
