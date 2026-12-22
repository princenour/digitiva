<p>{{ __('Bonjour :name,', ['name' => $quote->name]) }}</p>
<p>{{ __('Nous avons bien reçu votre demande (réf. #:id). Notre équipe vous répondra sous 48 heures ouvrées.', ['id' => $quote->id]) }}</p>
<blockquote style="border-left:4px solid #667436;padding-left:12px;color:#18241E">{!! nl2br(e($quote->message)) !!}</blockquote>
<p><img src="{{ asset('images/logo-email.png') }}" alt="DIGITIVA" width="120"></p>
<p>{{ __('L\'équipe DIGITIVA') }}</p>
