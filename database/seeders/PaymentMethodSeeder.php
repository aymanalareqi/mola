<?php

namespace Database\Seeders;

use App\Models\PaymentMethod;
use Illuminate\Database\Seeder;

class PaymentMethodSeeder extends Seeder
{
    public function run(): void
    {
        PaymentMethod::firstOrCreate(['code' => 'money-transfer'], [
            'name' => ['ar' => 'حوالة مالية', 'en' => 'Money transfer'],
            'sort_order' => 1,
        ]);

        PaymentMethod::firstOrCreate(['code' => 'bank-transfer'], [
            'name' => ['ar' => 'حوالة بنكية', 'en' => 'Bank transfer'],
            'sort_order' => 2,
        ]);
    }
}
