<?php

namespace App\Services;

use App\Mail\QuoteReceived;
use App\Mail\QuoteStaffNotification;
use App\Models\QuoteRequest;
use App\Models\Setting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class QuoteService
{
    public function create(array $data, ?UploadedFile $attachment, ?string $ip): QuoteRequest
    {
        $path = $name = null;
        if ($attachment) {
            // Disque privé (storage/app/private), nom aléatoire, extension issue du contenu réel.
            $ext = $attachment->guessExtension() ?: 'bin';
            $path = $attachment->storeAs('quotes/'.now()->format('Y/m'), Str::uuid().'.'.$ext, 'local');
            $name = Str::limit(preg_replace('/[^\p{L}\p{N}._ -]/u', '', basename($attachment->getClientOriginalName())), 150, '');
        }

        $quote = QuoteRequest::create([
            'service_id' => $data['service_id'] ?? null,
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'budget' => isset($data['budget']) ? __('quote.budget.'.$data['budget']) : null,
            'message' => $data['message'],
            'attachment_path' => $path,
            'attachment_name' => $name,
            'status' => 'new',
            'ip_address' => $ip,
        ]);

        $this->notify($quote);

        return $quote;
    }

    /** Un échec d'envoi d'e-mail ne doit jamais faire perdre la demande (déjà enregistrée). */
    private function notify(QuoteRequest $quote): void
    {
        try {
            Mail::to($quote->email)->send(new QuoteReceived($quote));
            if ($staff = Setting::get('contact_email')) {
                Mail::to($staff)->send(new QuoteStaffNotification($quote));
            }
        } catch (\Throwable $e) {
            Log::warning('Envoi e-mail devis impossible : '.$e->getMessage(), ['quote' => $quote->id]);
        }
    }
}
