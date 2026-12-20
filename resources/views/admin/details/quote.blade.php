<div class="mt-6 max-w-3xl space-y-3">
    @if ($model->client)
        <p class="card text-sm">{{ __('Cette demande est liée au client') }} <a class="font-semibold text-brand-700 hover:underline" href="{{ route('admin.resource.show', ['clients', $model->client_id]) }}">{{ $model->client->displayName() }}</a>.</p>
    @else
        @can('create', \App\Models\Client::class)
            <form method="POST" action="{{ route('admin.quotes.convert', $model->id) }}" class="card flex flex-wrap items-center justify-between gap-3" data-confirm data-confirm-title="{{ __('Convertir en client ?') }}" data-confirm-text="{{ __('Une fiche client (prospect) sera créée avec les coordonnées de cette demande.') }}" data-confirm-button="{{ __('Convertir') }}">@csrf
                <p class="text-sm">{{ __('Cette demande n\'est pas encore liée à un client.') }}</p>
                <button class="btn btn-primary"><x-admin.icon name="users" class="h-4 w-4" />{{ __('Convertir en client') }}</button>
            </form>
        @endcan
    @endif
    @if ($model->attachment_path)
        <a class="btn btn-ghost" href="{{ route('admin.quotes.attachment', $model->id) }}"><x-admin.icon name="download" class="h-4 w-4" />{{ __('Pièce jointe') }} ({{ $model->attachment_name }})</a>
    @endif
</div>
