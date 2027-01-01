<?php

use App\Enums\GazettePurchaseStatus;
use App\Filament\Resources\GazettePurchases\Pages\ViewGazettePurchase;
use App\Filament\Resources\PaymentMethods\Pages\ManagePaymentMethods;
use App\Mail\GazetteInvoiceMail;
use App\Models\Admin;
use App\Models\GazetteIssue;
use App\Models\GazettePurchase;
use App\Models\PaymentMethod;
use Database\Seeders\GazetteIssueSeeder;
use Database\Seeders\PaymentMethodSeeder;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\Transport\TransportInterface;

beforeEach(function (): void {
    $this->withoutVite();
    $this->seed(PaymentMethodSeeder::class);
});

it('makes seeded sample issues purchasable in development and preserves edited details', function (): void {
    $this->travelTo(now()->setDate(2026, 12, 20));
    Storage::fake();
    $privateDisk = Storage::fake('local');

    $this->seed(GazetteIssueSeeder::class);

    foreach (GazetteIssue::all() as $issue) {
        expect($issue->canBePurchased())->toBeTrue()
            ->and($privateDisk->get($issue->pdf_path))->toStartWith('%PDF-');
    }
    expect(GazetteIssue::count())->toBe(4)
        ->and(PaymentMethod::available()->count())->toBe(2);

    $url = '/en/gazette/sample-gazette-212';
    $this->get('/en/gazette?issue=sample-gazette-212')->assertOk()->assertSee('aria-controls="gazette-purchase-dialog-', false)
        ->assertSee('action="'.url($url.'/purchase').'"', false)->assertSeeText('1000.00 YER')
        ->assertSeeText('Deposit at Al Qutaibi Islamic Bank')->assertSeeText('Attach a sample receipt')->assertDontSeeText('Money transfer');
    $this->get($url.'/purchase')->assertRedirect('/en/gazette?issue=sample-gazette-212&purchase=1');
    $this->get('/uploads/gazette/issues/sample-gazette-212.pdf')->assertNotFound();

    $issue = GazetteIssue::where('slug', 'sample-gazette-212')->sole();
    $issue->update(['price' => '150.00', 'currency_code' => 'USD']);
    $method = PaymentMethod::where('code', 'qutaybi')->sole();
    $method->update(['published' => false]);

    $this->seed(GazetteIssueSeeder::class);

    expect($issue->refresh()->price)->toBe('150.00')
        ->and($issue->currency_code)->toBe('USD')
        ->and($method->refresh()->published)->toBeFalse();
});

it('only accepts published deposit banks with instructions and excludes legacy payments', function (): void {
    Storage::fake('local');
    $this->seed(GazetteIssueSeeder::class);
    $detail = '/gazette?issue=sample-gazette-212';
    $this->get($detail)->assertOk()->assertSeeText('اختر وسيلة الدفع')
        ->assertSeeText('إيداع بنك القطيبي')->assertSeeText('إيداع بنك عدن الإسلامي')
        ->assertSee('name="payment_method_id" x-model', false);
    $legacy = PaymentMethod::create([
        'code' => 'money-transfer', 'name' => ['ar' => 'حوالة مالية'], 'published' => true,
        'instructions' => ['ar' => 'تعليمات قديمة'], 'is_bank_deposit' => false,
    ]);
    PaymentMethod::where('code', 'aden-islamic')->sole()->update(['published' => false]);
    $this->get($detail)->assertOk()->assertSeeText('اختر وسيلة الدفع')->assertSeeText('إيداع بنك القطيبي')
        ->assertDontSeeText('إيداع بنك عدن الإسلامي')->assertDontSeeText('حوالة مالية');
    $this->post('/gazette/sample-gazette-212/purchase', [
        'buyer_name' => 'Buyer', 'buyer_email' => 'buyer@example.test', 'payment_method_id' => $legacy->id,
        'transfer_receipt' => UploadedFile::fake()->create('receipt.pdf', 10, 'application/pdf'),
        'quote' => '1000.00 YER',
    ])->assertSessionHasErrorsIn('gazettePurchase', 'payment_method_id');
    expect(GazettePurchase::count())->toBe(0);
});

it('offers bank deposits and preserves edited payment instructions when reseeded', function (): void {
    expect(PaymentMethod::orderBy('sort_order')->pluck('code')->all())->toBe(['qutaybi', 'aden-islamic'])
        ->and(PaymentMethod::available()->count())->toBe(0);

    Filament::setCurrentPanel('admin');
    Filament::bootCurrentPanel();
    $admin = Admin::create(['name' => 'Payments editor', 'email' => 'payments@example.test', 'password' => 'test-password']);
    $admin->assignRole(Role::findOrCreate('panel_user', Admin::GUARD));
    $this->actingAs($admin, Admin::GUARD)->get('/admin/payment-methods')->assertForbidden();
    foreach (['ViewAny', 'Update'] as $action) {
        $admin->givePermissionTo(Permission::findOrCreate($action.':PaymentMethod', Admin::GUARD));
    }

    $method = PaymentMethod::where('code', 'qutaybi')->sole();
    $this->get('/admin/payment-methods')->assertOk();
    $page = Livewire::test(ManagePaymentMethods::class);
    $page->callAction(TestAction::make('edit')->table($method), ['published' => true])
        ->assertHasActionErrors(['instructions.ar' => 'required']);
    $page->setActionData(['instructions.ar' => '<p><br></p>'])
        ->callMountedAction()->assertHasActionErrors(['instructions.ar' => 'required']);
    $page->setActionData(['instructions' => ['ar' => 'تعليمات إيداع تجريبية', 'en' => '<p>Test <strong>deposit</strong> instructions</p>']])
        ->callMountedAction()->assertHasNoActionErrors();

    $this->seed(PaymentMethodSeeder::class);
    expect($method->fresh()->published)->toBeTrue()
        ->and($method->fresh()->getTranslation('instructions', 'en'))->toBe('<p>Test <strong>deposit</strong> instructions</p>')
        ->and(PaymentMethod::count())->toBe(2);
});

it('records the quoted price, requires authorized transfer approval and restricts PDF downloads to a valid signed link', function (): void {
    Storage::fake('local')->put('gazette/issues/fixture.pdf', '%PDF-1.4');
    Mail::fake();
    config(['services.turnstile.site_key' => 'public-key', 'services.turnstile.secret_key' => 'private-key']);
    Http::fake(['challenges.cloudflare.com/turnstile/v0/siteverify' => Http::sequence()
        ->push(['success' => false])
        ->push(['success' => true])]);

    $issue = GazetteIssue::create([
        'issue_number' => '100',
        'slug' => 'purchase-example',
        'title' => ['ar' => 'عدد تجريبي', 'en' => 'Sample issue'],
        'published_on' => today()->subDay(),
        'pdf_path' => 'gazette/issues/fixture.pdf',
        'published' => true,
    ]);
    $method = PaymentMethod::where('code', 'qutaybi')->sole();
    $method->update(['published' => true, 'instructions' => [
        'ar' => "تعليمات تجريبية\n<em>نص حرفي</em>",
        'en' => '<p onclick="badClick()">Test <strong>deposit</strong> instructions</p><ol><li>First step</li></ol><script>badScript()</script>',
    ]]);
    $detail = '/en/gazette?issue=purchase-example';
    $url = '/en/gazette/purchase-example/purchase';
    $this->get($url)->assertNotFound();
    $issue->update(['price' => '1500.00', 'currency_code' => 'YER']);

    $this->get($url)->assertRedirect($detail.'&purchase=1');
    $this->get($detail)->assertOk()->assertSee('action="'.url($url).'"', false)
        ->assertSee('enctype="multipart/form-data"', false)->assertSeeText('Bank deposit receipt')
        ->assertDontSee('name="transfer_reference"', false)
        ->assertSee('name="transfer_receipt" type="file" required', false)
        ->assertSeeText('Deposit at Al Qutaibi Islamic Bank')->assertSee('<strong>deposit</strong>', false)
        ->assertSee('<ol><li>First step</li></ol>', false)->assertDontSee('badScript')->assertDontSee('badClick')
        ->assertDontSeeText('Money transfer')->assertSeeText('1500.00 YER');
    $this->get('/gazette?issue=purchase-example')->assertOk()->assertSee('<em>نص حرفي</em>')->assertSeeText('إرسال الطلب')->assertSeeText('إيصال الإيداع البنكي')->assertDontSeeText('حوال');
    $input = [
        'buyer_name' => 'Test buyer',
        'buyer_email' => 'buyer@example.test',
        'payment_method_id' => $method->id,
        'quote' => '1500.00 YER',
    ];
    $this->post($url, $input)->assertRedirect($detail.'&purchase=1')
        ->assertSessionHasErrorsIn('gazettePurchase', 'transfer_receipt');
    expect(GazettePurchase::count())->toBe(0);

    $receipt = UploadedFile::fake()->create('receipt.pdf', 10, 'application/pdf');
    $invalidPurchase = $this->from($detail)->post($url, [...$input, 'quote' => '100.00 YER', 'transfer_receipt' => $receipt])
        ->assertRedirect($detail.'&purchase=1')->assertSessionHasErrorsIn('gazettePurchase', 'quote')
        ->assertSessionHasInput('buyer_name', $input['buyer_name']);
    $this->withCookie(config('session.cookie'), $invalidPurchase->getCookie(config('session.cookie'))->getValue())
        ->get($detail.'&purchase=1')->assertOk()->assertSeeText(__('website.gazette.purchase.price_changed'))
        ->assertSee('value="Test buyer"', false)
        ->assertSee('x-init="if (true)', false);
    $this->post($url, [...$input, 'transfer_receipt' => UploadedFile::fake()->create('receipt.txt', 10, 'text/plain')])
        ->assertRedirect($detail.'&purchase=1')->assertSessionHasErrorsIn('gazettePurchase', 'transfer_receipt');
    expect(GazettePurchase::count())->toBe(0);

    $this->post($url, [...$input, 'transfer_receipt' => $receipt, 'cf-turnstile-response' => 'invalid'])
        ->assertSessionHasErrorsIn('gazettePurchase', 'verification');
    expect(GazettePurchase::count())->toBe(0);
    $this->get($detail)->assertOk()->assertSeeText('Submit request')
        ->assertSee('data-size="flexible"', false)
        ->assertSee('data-sitekey="public-key"', false)->assertDontSee('private-key');
    $input['cf-turnstile-response'] = 'valid';

    $submittedPurchase = $this->post($url, [...$input, 'transfer_receipt' => $receipt])
        ->assertRedirect($detail)
        ->assertSessionHas('gazette_purchase_receipt.email', $input['buyer_email']);
    Http::assertSent(fn ($request) => $request['secret'] === 'private-key' && $request['response'] === 'valid');
    $purchase = GazettePurchase::sole();
    Storage::disk('local')->assertExists($purchase->transfer_receipt_path);
    $this->get('/uploads/'.$purchase->transfer_receipt_path)->assertNotFound();
    expect($purchase->amount)->toBe('1500.00')->and($purchase->status)->toBe(GazettePurchaseStatus::Pending);
    $this->withCookie(config('session.cookie'), $submittedPurchase->getCookie(config('session.cookie'))->getValue())
        ->get($detail)->assertOk()->assertSee('<dialog id="gazette-purchase-receipt"', false)
        ->assertSeeText(__('website.gazette.purchase.received'))
        ->assertSeeText($input['buyer_email'])->assertSeeText($purchase->reference)
        ->assertDontSee('x-init="if (true)', false);
    $this->get($detail)->assertOk()->assertDontSee('id="gazette-purchase-receipt"', false);
    Mail::assertNothingSent();
    $link = URL::temporarySignedRoute('gazette.purchases.download', now()->addDay(), ['reference' => $purchase->reference]);
    $this->get($link)->assertNotFound();
    $this->get(route('gazette.purchases.download', ['reference' => $purchase->reference]))->assertForbidden();

    $issue->update(['price' => '1850.00']);
    Filament::setCurrentPanel('admin');
    Filament::bootCurrentPanel();
    $admin = Admin::create(['name' => 'Transfer reviewer', 'email' => 'reviewer@example.test', 'password' => 'test-password']);
    $admin->assignRole(Role::findOrCreate('panel_user', Admin::GUARD));
    foreach (['ViewAny', 'View'] as $action) {
        $admin->givePermissionTo(Permission::findOrCreate($action.':GazettePurchase', Admin::GUARD));
    }
    $this->actingAs($admin, Admin::GUARD);
    $receiptAction = TestAction::make('downloadTransferReceipt')->schemaComponent('transferDetails', 'infolist');
    Livewire::test(ViewGazettePurchase::class, ['record' => $purchase->id])
        ->assertSeeText(__('Payment details'))
        ->assertSeeText(__('Receipt attached'))
        ->assertActionHidden('approve')
        ->callAction($receiptAction)
        ->assertFileDownloaded('transfer-receipt-'.basename($purchase->transfer_receipt_path));
    $admin->givePermissionTo(Permission::findOrCreate('Update:GazettePurchase', Admin::GUARD));
    Livewire::test(ViewGazettePurchase::class, ['record' => $purchase->id])->callAction('approve')->assertHasNoActionErrors();

    $mail = Mail::sent(GazetteInvoiceMail::class)->sole();
    expect($purchase->fresh()->status)->toBe(GazettePurchaseStatus::Approved)
        ->and($purchase->fresh()->reviewed_by)->toBe($admin->id)
        ->and($purchase->fresh()->invoice_sent_at)->not->toBeNull()
        ->and($mail->purchase->amountLabel())->toBe('1500.00 YER');
    $this->get($mail->downloadUrl)->assertDownload('gazette-'.$issue->id.'.pdf');
    $this->get('/uploads/gazette/issues/fixture.pdf')->assertNotFound();

    expect($purchase->fresh()->confirmed_transfer_reference)->toBeNull();
    $legacy = $purchase->fresh()->replicate();
    $legacy->reference = (string) Str::uuid();
    $legacy->transfer_reference = 'TR-001';
    $legacy->confirmed_transfer_reference = 'TR-001';
    $legacy->save();

    $duplicate = $purchase->replicate(['reference', 'status', 'confirmed_transfer_reference', 'reviewed_by', 'reviewed_at', 'invoice_sent_at', 'transfer_receipt_path']);
    $duplicate->reference = (string) Str::uuid();
    $duplicate->transfer_reference = 'tr-001';
    $duplicate->save();
    Livewire::test(ViewGazettePurchase::class, ['record' => $duplicate->id])
        ->assertSeeText(__('No deposit receipt attached'))
        ->assertDontSeeText(__('Download deposit receipt'))
        ->callAction('approve')->assertHasNoActionErrors();
    expect($duplicate->fresh()->status)->toBe(GazettePurchaseStatus::Pending);
    Mail::assertSentCount(1);

    $this->travel(8)->days();
    $this->get($mail->downloadUrl)->assertForbidden();
});

it('lets staff retry a failed invoice and keeps rejected transfers ineligible for download', function (): void {
    Storage::fake('local')->put('gazette/issues/fixture.pdf', '%PDF-1.4');
    $issue = GazetteIssue::create([
        'issue_number' => '101', 'slug' => 'transfer-review', 'title' => ['ar' => 'عدد تجريبي'],
        'pdf_path' => 'gazette/issues/fixture.pdf',
    ]);
    $method = PaymentMethod::where('code', 'qutaybi')->sole();
    $purchase = GazettePurchase::create([
        'reference' => (string) Str::uuid(),
        'gazette_issue_id' => $issue->id,
        'payment_method_id' => $method->id,
        'buyer_name' => 'Test buyer',
        'buyer_email' => 'invoice@example.test',
        'locale' => 'ar',
        'issue_title' => $issue->title,
        'payment_method_name' => $method->getTranslation('name', 'ar'),
        'amount' => '50.00',
        'currency_code' => 'YER',
        'transfer_reference' => 'RETRY-01',
    ]);
    $rejected = $purchase->replicate();
    $rejected->reference = (string) Str::uuid();
    $rejected->transfer_reference = 'REJECT-01';
    $rejected->save();

    Filament::setCurrentPanel('admin');
    Filament::bootCurrentPanel();
    $admin = Admin::create(['name' => 'Reviewer', 'email' => 'review@example.test', 'password' => 'test-password']);
    $admin->assignRole(Role::findOrCreate(Admin::SUPER_ADMIN_ROLE, Admin::GUARD));
    $this->actingAs($admin, Admin::GUARD);

    $transport = Mockery::mock(TransportInterface::class);
    $transport->shouldReceive('send')->once()->andThrow(new TransportException('Test mail transport failure'));
    Mail::setSymfonyTransport($transport);
    Livewire::test(ViewGazettePurchase::class, ['record' => $purchase->id])->callAction('approve')->assertHasNoActionErrors();
    expect($purchase->fresh()->status)->toBe(GazettePurchaseStatus::Approved)
        ->and($purchase->fresh()->invoice_sent_at)->toBeNull();

    Mail::fake();
    Livewire::test(ViewGazettePurchase::class, ['record' => $purchase->id])
        ->callAction('sendInvoice')->assertHasNoActionErrors()->assertActionHidden('sendInvoice');
    expect($purchase->fresh()->invoice_sent_at)->not->toBeNull();

    Livewire::test(ViewGazettePurchase::class, ['record' => $rejected->id])->callAction('reject')->assertHasNoActionErrors();
    expect($rejected->fresh()->status)->toBe(GazettePurchaseStatus::Rejected)
        ->and($rejected->fresh()->invoice_sent_at)->toBeNull();
    $link = URL::temporarySignedRoute('gazette.purchases.download', now()->addDay(), ['reference' => $rejected->reference]);
    $this->get($link)->assertNotFound();
    Mail::assertSentCount(1);
});
