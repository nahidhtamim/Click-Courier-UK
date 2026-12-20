<?php

namespace Database\Seeders;

use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class TestUserSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::updateOrCreate(
            ['email' => 'driver@clickcourier.co.uk'],
            [
                'name' => 'John Smith',
                'first_name' => 'John',
                'last_name' => 'Smith',
                'password' => Hash::make(config('app.seed_driver_password') ?: 'password123'),
                'phone' => '+44 7700 900000',
                'is_admin' => false,
                'status' => 'pending',
                'auto_renew' => true,
                'driving_licence_front' => 'drivers/test/licence_front.pdf',
                'driving_licence_back' => 'drivers/test/licence_back.pdf',
                'insurance_document' => 'drivers/test/insurance.pdf',
            ]
        );

        foreach (['driving_licence_front', 'driving_licence_back', 'insurance_document'] as $field) {
            if (!Storage::disk('local')->exists($user->$field)) {
                Storage::disk('local')->put($user->$field, $this->placeholderPdf($field));
            }
        }

        $plan = Plan::where('slug', 'standard')->first();

        if ($plan && $user->subscriptions()->count() === 0) {
            Subscription::create([
                'user_id' => $user->id,
                'plan_id' => $plan->id,
                'stripe_checkout_session_id' => 'cs_test_demo_session',
                'status' => 'active',
                'amount_paid' => $plan->price,
                'starts_at' => now(),
                'ends_at' => now()->addMonths($plan->duration_months),
                'auto_renew' => true,
            ]);
        }
    }

    /** A one-page PDF that clearly says it is not a real document. */
    private function placeholderPdf(string $label): string
    {
        $text = "BT /F1 20 Tf 60 760 Td (PLACEHOLDER - test file: {$label}) Tj ET";
        $objects = [
            '<</Type/Catalog/Pages 2 0 R>>',
            '<</Type/Pages/Kids[3 0 R]/Count 1>>',
            '<</Type/Page/Parent 2 0 R/MediaBox[0 0 595 842]/Contents 4 0 R/Resources<</Font<</F1 5 0 R>>>>>>',
            '<</Length ' . strlen($text) . ">>\nstream\n{$text}\nendstream",
            '<</Type/Font/Subtype/Type1/BaseFont/Helvetica>>',
        ];

        $pdf = "%PDF-1.4\n";
        $xref = "xref\n0 6\n0000000000 65535 f \n";
        foreach ($objects as $i => $object) {
            $xref .= sprintf("%010d 00000 n \n", strlen($pdf));
            $pdf .= ($i + 1) . " 0 obj\n{$object}\nendobj\n";
        }

        return $pdf . $xref . "trailer<</Size 6/Root 1 0 R>>\nstartxref\n" . strlen($pdf) . "\n%%EOF\n";
    }
}
