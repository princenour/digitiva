@if ($errors->has('form'))<p role="alert" class="mt-3 rounded-lg border border-red-300 bg-red-50 px-3 py-2 text-sm text-red-800">{{ $errors->first('form') }}</p>@endif
@if ($errors->any() && ! $errors->has('form'))<p role="alert" class="mt-3 rounded-lg border border-red-300 bg-red-50 px-3 py-2 text-sm text-red-800">{{ __('Merci de corriger les champs signalés.') }}</p>@endif
