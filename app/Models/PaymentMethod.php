<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

#[Fillable(['code', 'name', 'instructions', 'published', 'sort_order', 'is_bank_deposit'])]
class PaymentMethod extends Model
{
    use HasTranslations;

    /** @var list<string> */
    public array $translatable = ['name', 'instructions'];

    public function getFallbackLocale(): string
    {
        return 'ar';
    }

    /** @param Builder<PaymentMethod> $query */
    #[Scope]
    protected function available(Builder $query): void
    {
        $query->where('is_bank_deposit', true)->where('code', '!=', 'money-transfer')
            ->where('published', true)->whereNotNull('instructions->ar')->where('instructions->ar', '!=', '');
    }

    /** @return HasMany<GazettePurchase, $this> */
    public function purchases(): HasMany
    {
        return $this->hasMany(GazettePurchase::class);
    }

    protected function casts(): array
    {
        return ['published' => 'boolean', 'is_bank_deposit' => 'boolean'];
    }
}
