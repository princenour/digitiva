<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** Les documents sont sur le disque PRIVÉ : accès uniquement via cette route, après contrôle des droits. */
class DocumentDownloadController extends Controller
{
    public function __invoke(Request $request, int $document): StreamedResponse
    {
        $doc = Document::findOrFail($document);
        Gate::authorize('view', $doc);
        abort_unless(Storage::disk('local')->exists($doc->path), 404);

        ActivityLogger::log('exported', $doc, __('Document téléchargé : :t', ['t' => $doc->title]), $doc->title);

        return Storage::disk('local')->download($doc->path, $doc->original_name);
    }
}
