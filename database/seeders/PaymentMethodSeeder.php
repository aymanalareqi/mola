<?php

namespace Database\Seeders;

use App\Models\PaymentMethod;
use Illuminate\Database\Seeder;

class PaymentMethodSeeder extends Seeder
{
    public function run(bool $includeDemoInstructions = false): void
    {
        $moneyTransfer = PaymentMethod::firstOrCreate(['code' => 'money-transfer'], [
            'name' => ['ar' => 'حوالة مالية', 'en' => 'Money transfer'],
            'sort_order' => 1,
        ]);

        $bankTransfer = PaymentMethod::firstOrCreate(['code' => 'bank-transfer'], [
            'name' => ['ar' => 'حوالة بنكية', 'en' => 'Bank transfer'],
            'sort_order' => 2,
        ]);

        if ($includeDemoInstructions && app()->environment(['local', 'testing'])) {
            $this->seedDemoInstructions($moneyTransfer, 'DEMO-MONEY-001');
            $this->seedDemoInstructions($bankTransfer, 'DEMO-BANK-001');
        }
    }

    private function seedDemoInstructions(PaymentMethod $method, string $reference): void
    {
        if ($method->published || $method->getTranslations('instructions') !== []) {
            return;
        }

        $method->update([
            'instructions' => [
                'ar' => "هذه وسيلة دفع تجريبية. لا ترسل أي مبلغ. أدخل مرجعًا تجريبيًا فريدًا مثل {$reference}.",
                'en' => "This is a demo payment method. Do not send money. Enter a unique test reference such as {$reference}.",
            ],
            'published' => true,
        ]);
    }
}
