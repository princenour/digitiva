@php
    $name = $field['name'];
    $type = $field['type'];
    $id = 'f_'.$name;
    $raw = old($name, $model?->{$name} ?? ($field['default'] ?? null));
    if (is_object($raw) && isset($raw->value)) { $raw = $raw->value; }
    if ($raw instanceof \Carbon\CarbonInterface) { $raw = $raw->format($type === 'date' ? 'Y-m-d' : 'Y-m-d\TH:i'); }
    $required = collect($field['rules'] ?? [])->contains(fn ($rule) => $rule === 'required');
    $readonly = ! empty($field['readonly']);
    $describedBy = trim(($errors->has($name) ? $id.'-error ' : '').(! empty($field['help']) ? $id.'-help' : ''));
    $extra = collect($field['attrs'] ?? [])->map(fn ($v, $k) => $k.'="'.e($v).'"')->implode(' ');
    $attrs = $extra.($required ? ' required' : '').($readonly ? ' readonly' : '').($errors->has($name) ? ' aria-invalid="true"' : '').($describedBy ? ' aria-describedby="'.$describedBy.'"' : '');
@endphp

<div>
    @if ($type === 'checkboxes')
        @php $checked = collect(old($name, $model ? $model->{$name}->pluck('id')->all() : []))->map(fn ($v) => (string) $v)->all(); @endphp
        <fieldset>
            <legend class="label">{{ $field['label'] }}</legend>
            <div class="grid gap-1 sm:grid-cols-2">
                @foreach ($field['options'] as $value => $text)
                    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="{{ $name }}[]" value="{{ $value }}" class="rounded border-gray-300 text-brand-700" @checked(in_array((string) $value, $checked, true))> {{ $text }}</label>
                @endforeach
            </div>
        </fieldset>
    @elseif ($type === 'checkbox')
        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" id="{{ $id }}" name="{{ $name }}" value="1" class="rounded border-gray-300 text-brand-700" @checked((bool) $raw)>
            {{ $field['label'] }}
        </label>
    @else
        <label for="{{ $id }}" class="label">{{ $field['label'] }}@if($required) <span aria-hidden="true" class="text-red-700">*</span>@endif</label>

        @switch($type)
            @case('textarea')
                <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $field['rows'] ?? 4 }}" class="input" {!! $attrs !!}>{{ $raw }}</textarea>
                @break
            @case('select')
                <select id="{{ $id }}" name="{{ $name }}" class="input" {!! $attrs !!} @disabled($readonly)>
                    @if (! $required || ! empty($field['nullable']))<option value="">—</option>@endif
                    @foreach ($field['options'] as $value => $text)
                        <option value="{{ $value }}" @selected((string) $raw === (string) $value)>{{ $text }}</option>
                    @endforeach
                </select>
                @break
            @case('image')
                @php $current = $model?->{$field['relation']}; @endphp
                @if ($current)
                    <img src="{{ $current->url }}" alt="{{ $current->alt_text }}" class="mb-2 h-24 w-auto rounded-lg border border-brand-100 object-cover" loading="lazy">
                    <label class="mb-2 flex items-center gap-2 text-sm"><input type="checkbox" name="{{ $name }}_remove" value="1" class="rounded border-gray-300"> {{ __('Retirer l\'image actuelle') }}</label>
                @endif
                <input id="{{ $id }}" name="{{ $name }}" type="file" accept="image/jpeg,image/png,image/webp,image/gif" class="input" {!! $attrs !!}>
                <label for="{{ $id }}_alt" class="label mt-2">{{ __('Texte alternatif de l\'image') }}</label>
                <input id="{{ $id }}_alt" name="{{ $name }}_alt" type="text" maxlength="255" value="{{ old($name.'_alt', $current?->alt_text) }}" class="input">
                @break
            @case('file')
                @if ($model?->original_name)<p class="mb-2 text-sm text-gray-700">{{ __('Fichier actuel :') }} <strong>{{ $model->original_name }}</strong> ({{ $model->sizeForHumans() }})</p>@endif
                <input id="{{ $id }}" name="{{ $name }}" type="file" accept="{{ $field['accept'] ?? '' }}" class="input" {!! $attrs !!}>
                @break
            @case('password')
                <input id="{{ $id }}" name="{{ $name }}" type="password" autocomplete="new-password" class="input" {!! $attrs !!}>
                @break
            @default
                <input id="{{ $id }}" name="{{ $name }}" type="{{ $type === 'datetime' ? 'datetime-local' : $type }}" value="{{ $raw }}" class="input" {!! $attrs !!}>
        @endswitch
    @endif

    @if (! empty($field['help']))<p id="{{ $id }}-help" class="mt-1 text-xs text-gray-600">{{ $field['help'] }}</p>@endif
    @error($name)<p id="{{ $id }}-error" class="mt-1 text-sm text-red-700" role="alert">{{ $message }}</p>@enderror
</div>
