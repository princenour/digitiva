<div class="mt-6 max-w-3xl">
    <a href="{{ route('admin.documents.download', $model->id) }}" class="btn btn-primary"><x-admin.icon name="download" class="h-4 w-4" />{{ __('Télécharger') }} ({{ $model->sizeForHumans() }})</a>
    <p class="mt-2 text-xs text-gray-500">{{ __('Fichier privé : le téléchargement est réservé aux utilisateurs autorisés et enregistré dans le journal.') }}</p>
</div>
