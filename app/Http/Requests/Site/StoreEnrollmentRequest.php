<?php

namespace App\Http\Requests\Site;

class StoreEnrollmentRequest extends AntiSpamRequest
{
    public function rules(): array
    {
        return $this->spamRules() + [
            'full_name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email:rfc', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+()\-.\s]{6,30}$/'],
            'motivation' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function attributes(): array
    {
        return ['full_name' => __('nom complet'), 'email' => __('adresse e-mail'), 'phone' => __('téléphone'), 'motivation' => __('motivation')];
    }
}
