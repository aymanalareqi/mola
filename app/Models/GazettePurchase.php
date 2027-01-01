<?php

namespace App\Models;

use App\Enums\GazettePurchaseStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property GazettePurchaseStatus $status
 */
#[Fillable(['reference', 'gazette_issue_id', 'payment_method_id', 'buyer_name', 'buyer_email', 'locale', 'issue_title', 'payment_method_name', 'amount', 'currency_code', 'transfer_reference', 'transfer_receipt_path'])]
class GazettePurchase extends Model
{
    /** @return BelongsTo<GazetteIssue, $this> */
    public function issue(): BelongsTo
    {
        return $this->belongsTo(GazetteIssue::class, 'gazette_issue_id');
    }

    public function paymentLabel(): string
    {
        return match ($this->payment_method_name) {
            'حوالة بنكية', 'Bank transfer' => __('Bank deposit'),
            'حوالة مالية', 'Money transfer' => __('Other payment method'),
            default => $this->payment_method_name,
        };
    }

    public function amountLabel(): string
    {
        return $this->amount.' '.$this->currency_code;
    }

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'status' => GazettePurchaseStatus::class,
            'reviewed_at' => 'immutable_datetime',
            'invoice_sent_at' => 'immutable_datetime',
        ];
    }
}
