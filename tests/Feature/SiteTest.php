<?php

use App\Models\ContactSubmission;
use App\Models\Faq;
use App\Models\PendingRegistration;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use PragmaRX\Google2FA\Google2FA;

beforeEach(function () {
    Mail::fake();
    Storage::fake('local');
    config(['stripe.secret' => null]);
    $this->seed(DatabaseSeeder::class);
    $this->admin = User::where('is_admin', true)->first();
    $this->driver = User::where('is_admin', false)->first();
    $this->plan = Plan::where('slug', 'standard')->first();
});

function registration(Plan $plan, array $overrides = []): array
{
    return array_merge([
        'first_name' => 'New', 'last_name' => 'Driver', 'email' => 'new@example.com',
        'password' => 'Testpass123', 'password_confirmation' => 'Testpass123', 'plan_id' => $plan->id,
        'driving_licence_front' => UploadedFile::fake()->create('a.pdf', 10, 'application/pdf'),
        'driving_licence_back' => UploadedFile::fake()->create('b.pdf', 10, 'application/pdf'),
        'insurance_document' => UploadedFile::fake()->create('c.pdf', 10, 'application/pdf'),
    ], $overrides);
}

function pendingFor(Plan $plan, array $overrides = []): PendingRegistration
{
    Storage::disk('local')->put('pending/old/a.pdf', 'x');

    return PendingRegistration::create(array_merge([
        'first_name' => 'New', 'last_name' => 'Driver', 'email' => 'new@example.com', 'password' => 'x',
        'driving_licence_front' => 'pending/old/a.pdf', 'driving_licence_back' => 'pending/old/a.pdf',
        'insurance_document' => 'pending/old/a.pdf', 'plan_id' => $plan->id, 'expires_at' => now()->addDay(),
    ], $overrides));
}

function checkout(array $metadata, string $status = 'paid'): object
{
    return \Stripe\Checkout\Session::constructFrom(['id' => 'cs_test_1', 'payment_status' => $status, 'metadata' => $metadata]);
}

test('public pages load and have no dead links', function (string $url) {
    $html = $this->get($url)->assertOk()->getContent();
    expect($html)->not->toContain('href="#"');
})->with(['/', '/about', '/pricing', '/contact', '/terms', '/privacy', '/faqs', '/register', '/login', '/forgot-password', '/admin/login']);

test('unknown pages show the branded 404 page', function () {
    $this->get('/nope')->assertNotFound()->assertSee('Page not found')->assertSee('Go to home page');
});

test('guests and admins are sent to the right place', function () {
    $this->get('/admin/drivers')->assertRedirect(route('admin.login'));
    $this->get('/dashboard')->assertRedirect(route('login'));
    $this->actingAs($this->admin)->get('/dashboard')->assertRedirect(route('admin.dashboard'));
    $this->actingAs($this->driver)->get('/admin/dashboard')->assertForbidden();
});

test('every driver and admin page loads', function () {
    foreach (['dashboard', 'profile', 'password.change', 'subscription', 'two-factor.show'] as $name) {
        $this->actingAs($this->driver)->get(route($name))->assertOk();
    }
    $this->get(route('subscription.invoice', $this->driver->subscriptions()->first()))->assertOk();

    foreach (['dashboard', 'drivers.index', 'contacts.index', 'plans.index', 'plans.create', 'subscriptions.index', 'documents.index', 'settings.index', 'faqs.index', 'password.show', 'two-factor.show'] as $name) {
        $this->actingAs($this->admin)->get(route("admin.$name"))->assertOk();
    }
    $this->get(route('admin.drivers.show', $this->driver))->assertOk();
});

test('prices are converted to pence without losing a penny', function () {
    expect(Plan::where('slug', 'standard')->first()->priceInPence())->toBe(7999)
        ->and(Plan::where('slug', 'pro')->first()->stripeLineItem()['price_data']['unit_amount'])->toBe(19999);
});

test('the active subscription ignores newer cancelled ones and expired ones', function () {
    $active = $this->driver->subscriptions()->first();
    Subscription::startFor($this->driver, $this->plan)->update(['status' => 'cancelled']);
    expect($this->driver->fresh()->activeSubscription->id)->toBe($active->id);

    $active->update(['ends_at' => now()->subDay()]);
    expect($this->driver->fresh()->activeSubscription)->toBeNull();

    $this->artisan('subscriptions:expire')->assertSuccessful();
    expect($active->fresh()->status)->toBe('expired');
});

test('a subscription cannot be claimed without a Stripe payment', function () {
    $this->driver->subscriptions()->delete();
    $this->actingAs($this->driver)->get('/subscription/buy/success?session_id=made-up&plan_id=' . $this->plan->id)
        ->assertRedirect(route('subscription'))->assertSessionHas('error');
    expect($this->driver->subscriptions()->count())->toBe(0);
});

test('a paid checkout creates exactly one subscription', function () {
    $this->driver->subscriptions()->delete();
    $meta = ['user_id' => $this->driver->id, 'plan_id' => $this->plan->id];

    expect(Subscription::fulfilCheckout(checkout($meta, 'unpaid')))->toBeNull()
        ->and(Subscription::fulfilCheckout(checkout([])))->toBeNull();

    Subscription::fulfilCheckout(checkout($meta));
    Subscription::fulfilCheckout(checkout($meta));
    expect($this->driver->subscriptions()->count())->toBe(1);
});

test('the Stripe webhook checks signatures and records a driver purchase', function () {
    config(['stripe.webhook_secret' => 'whsec_test']);
    $this->driver->subscriptions()->delete();
    $body = json_encode(['id' => 'evt_1', 'object' => 'event', 'type' => 'checkout.session.completed', 'data' => ['object' => [
        'id' => 'cs_test_9', 'object' => 'checkout.session', 'payment_status' => 'paid',
        'metadata' => ['user_id' => (string) $this->driver->id, 'plan_id' => (string) $this->plan->id],
    ]]]);
    $send = fn (string $signature) => $this->call('POST', '/stripe/webhook', [], [], [], ['HTTP_STRIPE_SIGNATURE' => $signature, 'CONTENT_TYPE' => 'application/json'], $body);

    $send('t=1,v1=bad')->assertStatus(400);
    $time = time();
    $send("t={$time},v1=" . hash_hmac('sha256', "{$time}.{$body}", 'whsec_test'))->assertOk();
    expect($this->driver->subscriptions()->where('stripe_checkout_session_id', 'cs_test_9')->count())->toBe(1);
});

test('a driver can register, and again after an abandoned attempt', function () {
    pendingFor($this->plan);

    $this->post('/register', registration($this->plan))->assertRedirect(route('dashboard'));

    $user = User::where('email', 'new@example.com')->firstOrFail();
    expect($user->activeSubscription->amount_paid)->toBe('79.99')
        ->and(PendingRegistration::count())->toBe(0);
    Storage::disk('local')->assertMissing('pending/old/a.pdf');
    Storage::disk('local')->assertExists($user->insurance_document);
});

test('abandoned registrations are pruned with their documents', function () {
    pendingFor($this->plan, ['expires_at' => now()->subDays(2)]);
    $this->artisan('registrations:prune')->assertSuccessful();
    expect(PendingRegistration::count())->toBe(0);
    Storage::disk('local')->assertMissing('pending/old/a.pdf');
});

test('two-factor setup shows a local QR code, survives a wrong code and can be completed', function (string $who, string $prefix) {
    $user = $this->$who;
    $this->actingAs($user)->post(route("{$prefix}two-factor.enable"))->assertRedirect(route("{$prefix}two-factor.setup"));
    $secret = $user->fresh()->two_factor_secret;

    $this->get(route("{$prefix}two-factor.setup"))->assertOk()->assertSee('data:image/svg+xml;base64,', false)->assertDontSee('googleapis.com/chart');
    $this->followingRedirects()->post(route("{$prefix}two-factor.confirm"), ['code' => '000000'])->assertOk()->assertSee('The code is invalid');

    $this->post(route("{$prefix}two-factor.confirm"), ['code' => (new Google2FA())->getCurrentOtp($secret)])->assertRedirect(route("{$prefix}two-factor.show"));
    expect($user->fresh()->hasTwoFactorEnabled())->toBeTrue();

    // Pressing "enable" again must not replace the working secret
    $this->post(route("{$prefix}two-factor.enable"));
    expect($user->fresh()->two_factor_secret)->toBe($secret);
})->with([['driver', ''], ['admin', 'admin.']]);

test('repeated wrong passwords and codes are blocked', function () {
    foreach (range(1, 5) as $i) {
        $this->post('/login', ['email' => $this->driver->email, 'password' => 'wrong']);
    }
    $this->from('/login')->post('/login', ['email' => $this->driver->email, 'password' => 'password123'])
        ->assertRedirect('/login')->assertSessionHasErrors('email');
    $this->assertGuest();

    $this->driver->update(['two_factor_secret' => (new Google2FA())->generateSecretKey(), 'two_factor_confirmed_at' => now()]);
    $session = ['2fa:user_id' => $this->driver->id];
    foreach (range(1, 5) as $i) {
        $this->withSession($session)->post('/two-factor-challenge', ['code' => '000000']);
    }
    $this->withSession($session)->post('/two-factor-challenge', ['code' => (new Google2FA())->getCurrentOtp($this->driver->two_factor_secret)]);
    $this->assertGuest();
});

test('contact form saves messages and shows errors with the typed text kept', function () {
    $this->post('/contact', ['first_name' => 'A', 'last_name' => 'B', 'email' => 'a@example.com', 'message' => 'Hi'])->assertSessionHas('success');
    expect(ContactSubmission::count())->toBe(1);

    $this->from('/contact')->followingRedirects()->post('/contact', ['first_name' => 'Keepme', 'email' => 'bad'])
        ->assertSee('Keepme')->assertSee('valid email address');
});

test('drivers can open their own documents only', function () {
    Storage::disk('local')->put($this->driver->insurance_document, '%PDF-1.4');
    $this->actingAs($this->driver)->get(route('profile.document', 'insurance_document'))->assertOk();
    $this->get(route('profile.document', 'password'))->assertNotFound();
});

test('admin can reject with a reason, then approve', function () {
    $this->actingAs($this->admin)->post(route('admin.drivers.reject', $this->driver), ['reason' => 'Insurance expired']);
    expect($this->driver->fresh())->status->toBe('rejected')->rejection_reason->toBe('Insurance expired');
    $this->actingAs($this->driver->fresh())->get('/dashboard')->assertSee('Insurance expired')->assertDontSee('refund');

    $this->actingAs($this->admin)->post(route('admin.drivers.approve', $this->driver));
    expect($this->driver->fresh())->status->toBe('approved')->rejection_reason->toBeNull();
});

test('plans with the same name or with payment history do not cause a crash', function () {
    $data = ['name' => 'Standard', 'tagline' => 'T', 'price' => 10, 'duration_months' => 1, 'commission_rate' => 1, 'renewal_price' => 5];
    $this->actingAs($this->admin)->post(route('admin.plans.store'), $data)->assertRedirect(route('admin.plans.index'));
    expect(Plan::where('slug', 'standard-2')->exists())->toBeTrue();

    $this->driver->subscriptions()->update(['status' => 'cancelled']);
    $this->delete(route('admin.plans.destroy', $this->plan))->assertSessionHas('error');
    $this->delete(route('admin.plans.destroy', Plan::where('slug', 'standard-2')->first()))->assertSessionHas('success');
});

test('admin can reorder FAQs', function () {
    [$first, $second] = Faq::orderBy('sort_order')->take(2)->pluck('id');
    $this->actingAs($this->admin)->post(route('admin.faqs.move', $second), ['direction' => 'up']);
    expect(Faq::orderBy('sort_order')->value('id'))->toBe($second);
    $this->post(route('admin.faqs.move', $second), ['direction' => 'up'])->assertSessionHas('success');
    $this->get(route('admin.faqs.index'))->assertSee('Move down');
});

test('emails show prices in pounds', function () {
    $subscription = $this->driver->subscriptions()->first();
    foreach ([new App\Mail\WelcomeEmail($this->driver, $this->plan), new App\Mail\SubscriptionPurchased($this->driver, $this->plan, $subscription)] as $mail) {
        expect($mail->render())->toContain('&pound;79.99')->not->toContain('R79.99');
    }
});

test('seeding again does not reset the admin password', function () {
    $this->admin->update(['password' => 'a-new-password']);
    $hash = $this->admin->fresh()->password;
    $this->seed(DatabaseSeeder::class);
    expect($this->admin->fresh()->password)->toBe($hash)->and(Faq::count())->toBe(8);
});

test('legal pages show the standard text until an admin saves their own', function () {
    $this->get('/terms')->assertSee('Self-employed status');
    $this->get('/privacy')->assertSee('Your rights')->assertDontSee('Tawk.to');

    App\Models\Setting::set('legal.terms_content', '<p>Custom terms</p>');
    $this->get('/terms')->assertSee('Custom terms')->assertDontSee('Self-employed status');
});

test('the demo banner only shows in demo mode', function () {
    $this->get('/')->assertDontSee('Demo site for review');
    config(['app.demo' => true]);
    $this->get('/')->assertSee('Demo site for review');
    $this->actingAs($this->admin)->get('/admin/dashboard')->assertSee('Demo site for review');
});

test('seeding outside local development needs its own admin password', function () {
    User::query()->delete();
    app()->detectEnvironment(fn () => 'demo');
    expect(fn () => (new Database\Seeders\AdminSeeder())->run())->toThrow(RuntimeException::class);

    config(['app.seed_admin_password' => 'from-the-host']);
    (new Database\Seeders\AdminSeeder())->run();
    expect(Hash::check('from-the-host', User::where('is_admin', true)->first()->password))->toBeTrue();
});
