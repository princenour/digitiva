@props(['tone' => 'neutral', 'label'])
@php $icon = ['success' => 'check', 'warning' => 'clock', 'danger' => 'x', 'info' => 'info'][$tone] ?? 'dot'; @endphp
<span class="status status-{{ $tone }}"><x-admin.icon :name="$icon" class="h-3.5 w-3.5" />{{ $label }}</span>
