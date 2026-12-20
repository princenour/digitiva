<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Services\MediaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;

class MediaController extends Controller
{
    public function index(Request $request): View
    {
        $items = Media::with('uploader')
            ->when($request->query('q'), fn ($q, $term) => $q->whereRaw('LOWER(original_name) LIKE ?', ['%'.mb_strtolower($term).'%']))
            ->latest()->paginate(24)->withQueryString();

        return view('admin.media.index', compact('items'));
    }

    public function store(Request $request, MediaService $service): RedirectResponse
    {
        $request->validate([
            'files' => ['required', 'array', 'max:20'],
            'files.*' => ['image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'alt_text' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            foreach ($request->file('files') as $file) {
                $service->store($file, $request->input('alt_text'), $request->user());
            }
        } catch (InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }

        \App\Services\ActivityLogger::log('created', null, __(':n média(s) importé(s)', ['n' => count($request->file('files'))]), __('Médiathèque'));

        return back()->with('success', __('Médias importés.'));
    }

    public function update(Request $request, Media $media): RedirectResponse
    {
        $media->update($request->validate(['alt_text' => ['nullable', 'string', 'max:255']]));

        return back()->with('success', __('Texte alternatif mis à jour.'));
    }

    public function destroy(Media $media): RedirectResponse
    {
        \App\Services\ActivityLogger::log('deleted', null, __('Média supprimé : :n', ['n' => $media->original_name]), $media->original_name);
        $media->delete(); // les FK *_media_id passent à NULL (nullOnDelete)

        return back()->with('success', __('Média supprimé.'));
    }
}
