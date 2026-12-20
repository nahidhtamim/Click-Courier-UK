<?php

use App\Models\PendingRegistration;
use App\Models\Subscription;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('subscriptions:expire', function () {
    $count = Subscription::where('status', 'active')
        ->whereNotNull('ends_at')
        ->where('ends_at', '<=', now())
        ->update(['status' => 'expired']);

    $this->info("{$count} subscription(s) marked as expired.");
})->purpose('Mark subscriptions past their end date as expired');

Artisan::command('registrations:prune', function () {
    // One extra day, so a late Stripe confirmation can still find its registration
    $pending = PendingRegistration::where('expires_at', '<=', now()->subDay())->get();
    $pending->each->discard();

    $this->info("{$pending->count()} abandoned registration(s) and their documents deleted.");
})->purpose('Delete abandoned registrations and their uploaded documents');

Schedule::command('subscriptions:expire')->hourly();
Schedule::command('registrations:prune')->daily();
