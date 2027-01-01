<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payment_methods', function (Blueprint $table) {
            $table->boolean('is_bank_deposit')->default(false);
        });

        DB::table('payment_methods')->where('code', 'money-transfer')->update(['published' => false]);
        $bank = DB::table('payment_methods')->where('code', 'bank-transfer')->first();
        if (! $bank) {
            return;
        }

        $name = json_decode($bank->name, true, flags: JSON_THROW_ON_ERROR);
        $instructions = json_decode($bank->instructions ?? '{}', true, flags: JSON_THROW_ON_ERROR);
        if (($name['ar'] ?? '') === 'حوالة بنكية') {
            $name['ar'] = 'إيداع بنكي';
        }
        if (($name['en'] ?? '') === 'Bank transfer') {
            $name['en'] = 'Bank deposit';
        }

        $updates = ['is_bank_deposit' => true, 'name' => json_encode($name, JSON_THROW_ON_ERROR)];
        if (($instructions['ar'] ?? '') === 'هذه وسيلة دفع تجريبية. لا ترسل أي مبلغ. أدخل مرجعًا تجريبيًا فريدًا مثل DEMO-BANK-001.'
            && ($instructions['en'] ?? '') === 'This is a demo payment method. Do not send money. Enter a unique test reference such as DEMO-BANK-001.') {
            $updates['instructions'] = json_encode([
                'ar' => 'هذه بيانات تجريبية. لا تودع أي مبلغ. أرفق إيصالًا تجريبيًا لاختبار الطلب.',
                'en' => 'Demo only. Do not deposit any money. Attach a sample receipt to test the request.',
            ], JSON_THROW_ON_ERROR);
        }
        DB::table('payment_methods')->where('id', $bank->id)->update($updates);
    }

    public function down(): void
    {
        Schema::table('payment_methods', function (Blueprint $table) {
            $table->dropColumn('is_bank_deposit');
        });
    }
};
