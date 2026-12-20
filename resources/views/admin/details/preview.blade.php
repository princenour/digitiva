<div class="mt-6 max-w-3xl">
    <a href="{{ route($r->key === 'articles' ? 'admin.preview.post' : 'admin.preview.project', $model->id) }}" target="_blank" rel="noopener" class="btn btn-ghost"><x-admin.icon name="eye" class="h-4 w-4" />{{ __('Aperçu avant publication') }}<span class="sr-only"> ({{ __('nouvel onglet') }})</span></a>
    <p class="mt-2 text-xs text-gray-500">{{ __('L\'aperçu n\'est visible que par les utilisateurs connectés et n\'est pas indexé.') }}</p>
</div>
