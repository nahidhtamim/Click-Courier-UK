<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class PendingRegistration extends Model
{
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'password',
        'phone',
        'driving_licence_front',
        'driving_licence_back',
        'insurance_document',
        'plan_id',
        'auto_renew',
        'stripe_checkout_session_id',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'auto_renew' => 'boolean',
        ];
    }

    /** Delete this registration together with its uploaded documents. */
    public function discard(): void
    {
        $directory = dirname($this->driving_licence_front);

        if (str_starts_with($directory, 'pending/')) {
            Storage::disk('local')->deleteDirectory($directory);
        }

        $this->delete();
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }
}
