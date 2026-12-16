<p>{{ __('Nouvelle demande de devis #:id', ['id' => $quote->id]) }}</p>
<ul>
    <li>{{ __('Nom') }} : {{ $quote->name }}</li>
    <li>{{ __('E-mail') }} : {{ $quote->email }}</li>
    <li>{{ __('Téléphone') }} : {{ $quote->phone ?: '—' }}</li>
    <li>{{ __('Service') }} : {{ $quote->service?->title ?: '—' }}</li>
    <li>{{ __('Budget') }} : {{ $quote->budget ?: '—' }}</li>
</ul>
<p><a href="{{ route('admin.resource.show', ['resource' => 'devis', 'id' => $quote->id]) }}">{{ __('Ouvrir dans l\'administration') }}</a></p>
