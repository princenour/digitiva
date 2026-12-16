<?php

namespace App\Http\Requests\Site;

class StoreQuoteRequest extends AntiSpamRequest
{
    public const BUDGETS = ['lt_100k', '100k_300k', '300k_1m', 'gt_1m', 'tbd'];

    public function rules(): array
    {
        return $this->spamRules() + [
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email:rfc', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+()\-.\s]{6,30}$/'],
            'service_id' => ['nullable', 'integer', 'exists:services,id'],
            'budget' => ['nullable', 'in:'.implode(',', self::BUDGETS)],
            'message' => ['required', 'string', 'min:20', 'max:5000'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:5120'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => __('nom complet'), 'email' => __('adresse e-mail'), 'phone' => __('téléphone'),
            'service_id' => __('service'), 'budget' => __('budget'), 'message' => __('description du besoin'),
            'attachment' => __('pièce jointe'),
        ];
    }
}
