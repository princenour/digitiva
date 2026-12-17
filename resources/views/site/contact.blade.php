@extends('layouts.public')
@section('title', __('Contact et demande de devis'))
@section('description', __('Décrivez votre projet : DIGITIVA vous répond sous 48 heures avec une proposition adaptée.'))
@section('content')
    @include('partials.page-head', ['title' => __('Parlons de votre projet'), 'eyebrow' => __('Contact & devis'), 'lead' => __('Remplissez le formulaire : nous vous répondons sous 48 heures ouvrées.')])
    <div class="mx-auto grid max-w-7xl gap-10 px-4 py-16 sm:px-6 lg:grid-cols-3">
        <form method="POST" action="{{ route('contact.store') }}" enctype="multipart/form-data" class="card space-y-4 lg:col-span-2" data-reveal novalidate>
            @csrf
            @include('partials.form-errors')
            @include('partials.antispam', ['token' => $token])
            <div class="grid gap-4 sm:grid-cols-2">
                @include('partials.input', ['name' => 'name', 'label' => __('Nom complet'), 'required' => true, 'autocomplete' => 'name'])
                @include('partials.input', ['name' => 'email', 'label' => __('Adresse e-mail'), 'type' => 'email', 'required' => true, 'autocomplete' => 'email'])
                @include('partials.input', ['name' => 'phone', 'label' => __('Téléphone'), 'type' => 'tel', 'autocomplete' => 'tel'])
                <div>
                    <label for="service_id" class="label">{{ __('Service souhaité') }}</label>
                    <select id="service_id" name="service_id" class="input">
                        <option value="">{{ __('— Je ne sais pas encore —') }}</option>
                        @foreach ($services as $s)<option value="{{ $s->id }}" @selected((string) old('service_id', $selected) === (string) $s->id)>{{ $s->title }}</option>@endforeach
                    </select>
                    @error('service_id')<p class="mt-1 text-sm text-red-700" role="alert">{{ $message }}</p>@enderror
                </div>
            </div>
            <div>
                <label for="budget" class="label">{{ __('Budget indicatif') }}</label>
                <select id="budget" name="budget" class="input">
                    <option value="">—</option>
                    @foreach (\App\Http\Requests\Site\StoreQuoteRequest::BUDGETS as $b)<option value="{{ $b }}" @selected(old('budget') === $b)>{{ __('quote.budget.'.$b) }}</option>@endforeach
                </select>
            </div>
            @include('partials.input', ['name' => 'message', 'label' => __('Description de votre besoin'), 'textarea' => true, 'rows' => 7, 'required' => true])
            <div>
                <label for="attachment" class="label">{{ __('Pièce jointe (facultatif)') }}</label>
                <input id="attachment" name="attachment" type="file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" class="input" aria-describedby="att-help">
                <p id="att-help" class="mt-1 text-xs text-gray-600">{{ __('PDF, Word, JPG ou PNG — 5 Mo maximum.') }}</p>
                @error('attachment')<p class="mt-1 text-sm text-red-700" role="alert">{{ $message }}</p>@enderror
            </div>
            <button class="btn btn-primary btn-shine px-8 py-3" data-magnetic>{{ __('Envoyer ma demande') }}</button>
        </form>

        <aside class="space-y-4">
            <div class="card">
                <h2 class="font-semibold">{{ __('Nos coordonnées') }}</h2>
                <ul class="mt-3 space-y-2 text-sm">
                    @if ($m = \App\Models\Setting::get('contact_email'))<li><a class="text-brand-700 underline" href="mailto:{{ $m }}">{{ $m }}</a></li>@endif
                    @if ($p = \App\Models\Setting::get('contact_phone'))<li><a class="text-brand-700 underline" href="tel:{{ preg_replace('/[^0-9+]/', '', $p) }}">{{ $p }}</a></li>@endif
                    @if ($a = \App\Models\Setting::get('contact_address'))<li>{{ $a }}</li>@endif
                </ul>
            </div>
            <div class="card bg-brand-800 text-white">
                <h2 class="font-semibold text-gold">{{ __('Et ensuite ?') }}</h2>
                <ol class="mt-3 list-decimal space-y-2 pl-5 text-sm text-white/80">
                    <li>{{ __('Vous recevez une confirmation par e-mail.') }}</li>
                    <li>{{ __('Un responsable de département analyse votre besoin.') }}</li>
                    <li>{{ __('Nous vous envoyons une proposition chiffrée.') }}</li>
                </ol>
            </div>
        </aside>
    </div>
@endsection
