<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\Site\StoreQuoteRequest;
use App\Models\Service;
use App\Services\QuoteService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function create(Request $request): View
    {
        $services = Service::published()->orderBy('sort_order')->get(['id', 'title', 'title_en', 'slug']);

        return view('site.contact', [
            'services' => $services,
            'selected' => $services->firstWhere('slug', $request->query('service'))?->id,
            'token' => \App\Http\Requests\Site\AntiSpamRequest::token(),
        ]);
    }

    public function store(StoreQuoteRequest $request, QuoteService $service): RedirectResponse
    {
        $data = $request->safe()->except(['attachment', 'website', '_ts']);
        $service->create($data, $request->file('attachment'), $request->ip());

        return redirect()->route('contact')->with('success', __('Merci ! Votre demande est bien enregistrée. Un e-mail de confirmation vous a été envoyé.'));
    }
}
