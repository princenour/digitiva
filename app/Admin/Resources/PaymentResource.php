<?php

namespace App\Admin\Resources;

use App\Admin\Resource;
use App\Support\Money;
use App\Models\Payment;
use App\Models\Invoice;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PaymentResource extends Resource
{
    public function model(): string { return Payment::class; }
    public function label(): string { return __('Paiements'); }
    public function singular(): string { return __('paiement'); }
    public function permission(): string { return 'payments.manage'; }
    public function with(): array { return ['invoice.client']; }
    public function sort(): array { return ['paid_on', 'desc']; }

    public function columns(): array
    {
        return [
            ['label' => __('Facture'), 'value' => fn ($m) => $m->invoice?->number],
            ['label' => __('Client'), 'value' => fn ($m) => $m->invoice?->client?->displayName()],
            ['label' => __('Montant'), 'value' => fn ($m) => Money::format($m->amount)],
            ['label' => __('Date'), 'value' => fn ($m) => $m->paid_on->format('d/m/Y')],
            ['label' => __('Moyen'), 'value' => fn ($m) => $m->method->label(), 'badge' => true],
            ['label' => __('Origine'), 'value' => fn () => __('Saisi manuellement'), 'badge' => true, 'tone' => fn () => 'info'],
        ];
    }

    public function filters(): array
    {
        return [
            'method' => ['label' => __('Moyen'), 'options' => \App\Enums\PaymentMethod::options(), 'apply' => fn (Builder $q, $v) => $q->where('method', $v)],
        ];
    }

    public function fields(?Model $m): array
    {
        $invoices = Invoice::with('client')->whereIn('status', ['sent', 'paid'])->orderByDesc('id')->get()
            ->mapWithKeys(fn ($i) => [$i->id => $i->number.' — '.$i->client?->name.' — '.Money::format($i->amount)])->all();

        return [
            ['name' => 'invoice_id', 'label' => __('Facture'), 'type' => 'select', 'options' => $invoices, 'default' => request('invoice'), 'rules' => ['required', Rule::in(array_keys($invoices))]],
            ['name' => 'amount', 'label' => __('Montant reçu (FCFA)'), 'type' => 'number', 'attrs' => ['min' => 1, 'step' => 1],
                'help' => __('Ne peut pas dépasser le reste à payer de la facture.'), 'rules' => ['required', 'numeric', 'min:1']],
            ['name' => 'paid_on', 'label' => __('Date du paiement'), 'type' => 'date', 'default' => now()->toDateString(), 'rules' => ['required', 'date', 'before_or_equal:today']],
            ['name' => 'method', 'label' => __('Moyen de paiement'), 'type' => 'select', 'options' => \App\Enums\PaymentMethod::options(), 'rules' => ['required', Rule::enum(\App\Enums\PaymentMethod::class)]],
            ['name' => 'reference', 'label' => __('Référence (transaction, chèque…)'), 'type' => 'text', 'rules' => ['nullable', 'string', 'max:100']],
            ['name' => 'notes', 'label' => __('Notes'), 'type' => 'textarea', 'rows' => 3, 'rules' => ['nullable', 'string', 'max:2000']],
        ];
    }

    /** Le total des paiements ne doit jamais dépasser le montant de la facture. */
    public function rules(?Model $model): array
    {
        $rules = parent::rules($model);
        $rules['amount'][] = function ($attr, $value, $fail) use ($model) {
            $invoice = Invoice::find(request('invoice_id'));
            if (! $invoice) {
                return;
            }
            $others = (float) $invoice->payments()->when($model, fn ($q) => $q->whereKeyNot($model->id))->sum('amount');
            if ($others + (float) $value > (float) $invoice->amount) {
                $fail(__('Ce montant dépasse le reste à payer (:max).', ['max' => Money::format($invoice->amount - $others)]));
            }
        };

        return $rules;
    }

    public function prepare(array $data, ?Model $m, Request $r): array
    {
        if (! $m) {
            $data['recorded_by'] = $r->user()->id;
        }

        return $data;
    }

    public function titleOf(Model $model): string
    {
        return Money::format($model->amount).' — '.$model->invoice?->number;
    }
}
