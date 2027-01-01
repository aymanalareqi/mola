<?php

namespace Database\Seeders;

use App\Models\PaymentMethod;
use Illuminate\Database\Seeder;

class PaymentMethodSeeder extends Seeder
{
    public function run(bool $includeDemoInstructions = false): void
    {
        $demo = [
            'ar' => 'هذه بيانات تجريبية. لا تودع أي مبلغ. أرفق إيصالًا تجريبيًا لاختبار الطلب.',
            'en' => 'Demo only. Do not deposit any money. Attach a sample receipt to test the request.',
        ];

        $generic = PaymentMethod::where('code', 'bank-transfer')->first();
        if ($generic && $generic->getTranslations('instructions') == $demo) {
            $generic->update(['published' => false]);
        }

        foreach ([
            ['qutaybi', 'إيداع بنك القطيبي', 'Deposit at Al Qutaibi Islamic Bank', 'بنك القطيبي الإسلامي', 'Al Qutaibi Islamic Bank', 1],
            ['aden-islamic', 'إيداع بنك عدن الإسلامي', 'Deposit at Aden Islamic Bank', 'بنك عدن الإسلامي للتمويل الأصغر', 'Aden Islamic Microfinance Bank', 2],
        ] as [$code, $ar, $en, $oldAr, $oldEn, $order]) {
            $method = PaymentMethod::firstOrCreate(['code' => $code], [
                'name' => ['ar' => $ar, 'en' => $en],
                'is_bank_deposit' => true,
                'sort_order' => $order,
            ]);

            if ($method->getTranslations('name') == ['ar' => $oldAr, 'en' => $oldEn]) {
                $method->name = ['ar' => $ar, 'en' => $en];
            }

            if ($includeDemoInstructions && app()->environment(['local', 'testing'])
                && ! $method->published && $method->getTranslations('instructions') === []) {
                $method->instructions = [
                    'ar' => $ar.' — '.$demo['ar'],
                    'en' => $en.' — '.$demo['en'],
                ];
                $method->published = true;
            }

            if ($method->isDirty()) {
                $method->save();
            }
        }
    }
}
