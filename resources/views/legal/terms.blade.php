{{-- Default Terms & Conditions. Shown until an admin saves their own text under Site Content. --}}
@php
    $company = setting('company.copyright') ?: 'Click Courier UK LTD';
    $email = setting('company.email') ?: 'info@clickcourier.co.uk';
@endphp
<p><strong>Last updated: 20 December 2026</strong></p>
<p>These terms apply when you use this website, register as a driver or buy a subscription. "We", "us" and "our" mean {{ $company }}. "You" means the person using the website or holding a driver account. By registering, you agree to these terms.</p>

<h2>1. Who can register</h2>
<p>To register as a driver you must:</p>
<ul>
    <li>be at least 18 years old and allowed to work in the United Kingdom;</li>
    <li>hold a valid driving licence for the vehicle you use;</li>
    <li>hold suitable insurance for courier work; and</li>
    <li>give us accurate information and genuine, up-to-date documents.</li>
</ul>
<p>Tell us promptly if your licence, insurance or contact details change. You can replace your documents in your dashboard, and we will check them again.</p>

<h2>2. Review of your application</h2>
<p>Registering and paying for a plan does not guarantee approval. We review your details and documents and may approve or reject your application. If we reject it, we will tell you why, cancel your subscription and refund what you paid for it to your original payment method.</p>

<h2>3. Your account</h2>
<p>Keep your password private and do not share your account. We recommend turning on two-factor authentication. Contact us straight away if you think someone else has used your account.</p>

<h2>4. Subscriptions and payment</h2>
<ul>
    <li>The price, length and commission rate of each plan are shown on our <a href="/pricing">Pricing Plans</a> page before you buy.</li>
    <li>Payments are in pounds sterling and are handled by Stripe. We do not receive or store your full card details.</li>
    <li>The price covers the period shown for your plan. We will not take a renewal payment without first telling you the amount and asking you to confirm it.</li>
    <li>If we change a plan, the change does not affect a period you have already paid for.</li>
</ul>

<h2>5. Cancelling</h2>
<p>You can cancel your subscription at any time from your dashboard, and we will confirm it by email. Cancelling does not automatically give you a refund. If you believe you are owed one, contact us and we will look into it. Nothing in this section limits any refund or cancellation right you have by law.</p>

<h2>6. Self-employed status</h2>
<p>Drivers are independent and self-employed. Nothing in these terms makes you our employee, worker, agent or partner. You are responsible for your own tax, National Insurance, vehicle, fuel, insurance and other costs.</p>

<h2>7. Availability of work</h2>
<p>A subscription gives you access to our services. It is not a promise of a particular number of jobs or level of earnings. Figures on this website are a general guide and may change.</p>

<h2>8. Acceptable use</h2>
<p>You must not:</p>
<ul>
    <li>upload false, altered or someone else's documents;</li>
    <li>use the website for anything unlawful or fraudulent;</li>
    <li>try to access other people's accounts or data; or</li>
    <li>disrupt, overload or attempt to break the security of the website.</li>
</ul>

<h2>9. Suspension and closing accounts</h2>
<p>We may suspend or close an account if these terms are seriously or repeatedly broken, if documents are invalid, or if the law requires it. Where we reasonably can, we will tell you the reason. You can delete your account yourself at any time from My Profile. Deletion is permanent.</p>

<h2>10. Our website</h2>
<p>We aim to keep the website available and accurate, but we cannot promise it will always be uninterrupted or free of errors. The content and branding on this website belong to us or our licensors and may not be copied for commercial use without permission.</p>

<h2>11. Our responsibility to you</h2>
<p>Nothing in these terms limits liability for death or personal injury caused by negligence, for fraud, or for anything else that cannot be limited by law. Otherwise, we are not responsible for losses that were not a reasonably foreseeable result of our breaking these terms, or for events outside our reasonable control.</p>

<h2>12. Privacy</h2>
<p>Our <a href="/privacy">Privacy Policy</a> explains how we use your personal information.</p>

<h2>13. Changes to these terms</h2>
<p>We may update these terms. The date at the top shows the latest version. If a change significantly affects you, we will tell account holders by email or on the website before it applies.</p>

<h2>14. Governing law</h2>
<p>These terms are governed by the law of England and Wales. If you live in Scotland or Northern Ireland, you may also rely on any mandatory rights you have there and bring a claim in your local courts.</p>

<h2>15. Contact us</h2>
<p>Questions about these terms? Email <a href="mailto:{{ $email }}">{{ $email }}</a> or use our <a href="/contact">contact form</a>.</p>
