<?php

namespace App\Http\Requests\Site;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Crypt;

/**
 * Anti-spam sans service tiers : champ piège (honeypot) + délai minimal de remplissage
 * (jeton chiffré horodaté) ; s'ajoute au throttle des routes.
 */
abstract class AntiSpamRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public static function token(): string
    {
        return Crypt::encryptString((string) now()->timestamp);
    }

    protected function spamRules(): array
    {
        return ['website' => ['nullable', 'max:0'], '_ts' => ['required', 'string']];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v) {
            if ($v->errors()->has('_ts') || $v->errors()->has('website')) {
                $v->errors()->add('form', __('Envoi refusé, rechargez la page et réessayez.'));

                return;
            }
            try {
                $age = now()->timestamp - (int) Crypt::decryptString($this->input('_ts'));
            } catch (\Throwable) {
                $age = -1;
            }
            if ($age < 3 || $age > 7200) {
                $v->errors()->add('form', __('Formulaire expiré ou envoyé trop vite, réessayez.'));
            }
        });
    }
}
