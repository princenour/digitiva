@php
    $id = 'in_'.$name;
    $isReq = ! empty($required);
    $desc = $errors->has($name) ? $id.'-err' : null;
@endphp
<div>
    <label for="{{ $id }}" class="label">{{ $label }}@if($isReq) <span class="text-red-700" aria-hidden="true">*</span><span class="sr-only">({{ __('obligatoire') }})</span>@endif</label>
    @if (! empty($textarea))
        <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $rows ?? 4 }}" class="input" @required($isReq) @if($desc) aria-invalid="true" aria-describedby="{{ $desc }}" @endif>{{ old($name) }}</textarea>
    @else
        <input id="{{ $id }}" name="{{ $name }}" type="{{ $type ?? 'text' }}" value="{{ old($name) }}" class="input" @required($isReq)
               @if(! empty($autocomplete)) autocomplete="{{ $autocomplete }}" @endif @if($desc) aria-invalid="true" aria-describedby="{{ $desc }}" @endif>
    @endif
    @error($name)<p id="{{ $id }}-err" class="mt-1 text-sm text-red-700" role="alert">{{ $message }}</p>@enderror
</div>
