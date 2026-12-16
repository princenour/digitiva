<p>{{ __('Bonjour :name,', ['name' => $quote->name]) }}</p>
<p>{{ __('Nous avons bien reçu votre demande (réf. #:id). Notre équipe vous répondra sous 48 heures ouvrées.', ['id' => $quote->id]) }}</p>
<blockquote style="border-left:4px solid #E5C92F;padding-left:12px;color:#17231D">{!! nl2br(e($quote->message)) !!}</blockquote>
<p>{{ __('L\'équipe DIGITIVA') }}</p>
