<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ClientStatus;
use App\Enums\ClientType;
use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\QuoteRequest;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

/** Transforme une demande de devis en fiche client (prospect), sans doublon. */
class QuoteConversionController extends Controller
{
    public function __invoke(Request $request, int $quote): RedirectResponse
    {
        $q = app('admin.resources')->get('devis')->scope(QuoteRequest::query(), $request->user())->findOrFail($quote);
        Gate::authorize('update', $q);
        Gate::authorize('create', Client::class);

        if ($q->client_id) {
            return back()->with('error', __('Cette demande est déjà liée à un client.'));
        }

        $client = DB::transaction(function () use ($q) {
            $client = Client::where('email', $q->email)->first() ?? Client::create([
                'name' => $q->name, 'email' => $q->email, 'phone' => $q->phone,
                'type' => ClientType::Individual, 'status' => ClientStatus::Prospect,
                'notes' => __('Créé depuis la demande de devis du :d.', ['d' => $q->created_at->format('d/m/Y')]),
            ]);
            $q->update(['client_id' => $client->id]);

            return $client;
        });
        ActivityLogger::log('converted', $client, __('Demande de devis convertie en client : :n', ['n' => $client->name]), $client->name);

        return redirect()->route('admin.resource.show', ['clients', $client->id])->with('success', __('Fiche client prête.'));
    }
}
