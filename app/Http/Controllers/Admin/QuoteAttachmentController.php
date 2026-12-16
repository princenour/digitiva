<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuoteRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** Pièces jointes des devis : disque privé, jamais d'URL publique. */
class QuoteAttachmentController extends Controller
{
    public function __invoke(Request $request, int $id): StreamedResponse
    {
        $resource = app('admin.resources')->get('devis');
        $quote = $resource->scope(QuoteRequest::query(), $request->user())->findOrFail($id);

        abort_unless($quote->attachment_path && Storage::disk('local')->exists($quote->attachment_path), 404);

        return Storage::disk('local')->download($quote->attachment_path, $quote->attachment_name);
    }
}
