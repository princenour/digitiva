<p>{{ __('Bonjour :name,', ['name' => $enrollment->full_name]) }}</p>
<p>{{ __('Votre demande d\'inscription à « :course » est enregistrée. Statut : :status.', ['course' => $enrollment->course->title, 'status' => $enrollment->status->label()]) }}</p>
<p>{{ __('Nous reviendrons vers vous pour confirmer votre place.') }}</p>
<p><img src="{{ asset('images/logo-email.png') }}" alt="DIGITIVA" width="120"></p>
<p>{{ __('L\'équipe DIGITIVA Academy') }}</p>
