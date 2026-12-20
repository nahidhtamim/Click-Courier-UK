<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        // Starter content only: never touch FAQs an admin has written
        if (Faq::exists()) {
            return;
        }

        $faqs = [
            'How do I sign up as a driver?' => 'Choose a plan on the Pricing Plans page, fill in your details on the registration form, upload your documents and complete your payment. You can then log in to your dashboard straight away while our team reviews your account.',
            'What documents do I need?' => 'You need the front and back of your driving licence and your insurance details. Each file can be a JPG, PNG or PDF of up to 5MB.',
            'What happens after I register?' => "Our team checks your documents. Your dashboard shows your account status, and we'll email you as soon as a decision has been made.",
            'Which plan should I choose?' => 'Each plan has its own price, length and commission rate. Compare them side by side on the Pricing Plans page.',
            'Can I cancel my subscription?' => 'Yes. Log in, open Subscription in your dashboard and choose Cancel Subscription. If you want a different plan, cancel your current one first and then pick a new one.',
            'Where can I find my invoices?' => 'Open Subscription in your dashboard. Every payment is listed there with an invoice you can print or save as a PDF.',
            'How do I replace a document?' => 'Go to My Profile in your dashboard and upload the new file. Our team will verify your documents again after any change.',
            'How do I keep my account secure?' => 'Use a strong password and turn on Two-Factor Auth in your dashboard. You will then need a code from your authenticator app each time you log in.',
        ];

        $order = 1;
        foreach ($faqs as $question => $answer) {
            Faq::create(['question' => $question, 'answer' => $answer, 'sort_order' => $order++, 'is_active' => true]);
        }
    }
}
