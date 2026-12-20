{{-- Default Privacy Policy. Shown until an admin saves their own text under Site Content.
     Keep this in step with the code: what is stored, who receives it, and how long it is kept. --}}
@php
    $company = setting('company.copyright') ?: 'Click Courier UK LTD';
    $email = setting('company.email') ?: 'info@clickcourier.co.uk';
@endphp
<p><strong>Last updated: 20 December 2026</strong></p>
<p>This policy explains how {{ $company }} ("we", "us") collects and uses your personal information. We are the data controller for the information described here. You can contact us about it at <a href="mailto:{{ $email }}">{{ $email }}</a>.</p>

<h2>1. Information we collect</h2>
<ul>
    <li><strong>Account details:</strong> your name, email address, phone number (if you give it) and password. Passwords are stored in a scrambled form that we cannot read.</li>
    <li><strong>Driver documents:</strong> copies of the front and back of your driving licence and your insurance details. These may show information such as your photo, date of birth, address and licence number.</li>
    <li><strong>Subscription records:</strong> your plan, dates, amounts paid and payment reference. Your card details go directly to Stripe, and we do not receive or store the full card number.</li>
    <li><strong>Messages:</strong> the name, contact details and message you send through our contact form.</li>
    <li><strong>Technical information:</strong> your IP address, browser type and activity needed to keep you logged in and protect the website.</li>
    <li><strong>Security settings:</strong> if you turn on two-factor authentication, the key used to check your codes.</li>
</ul>

<h2>2. How we use it, and our legal reasons</h2>
<ul>
    <li><strong>To create and run your account, review your application and provide your subscription:</strong> needed for our contract with you, or to take steps you ask for before entering one.</li>
    <li><strong>To check your licence and insurance, prevent fraud and keep the website secure:</strong> our legitimate interest in running a safe and trustworthy service.</li>
    <li><strong>To answer your messages:</strong> our legitimate interest in helping people who contact us.</li>
    <li><strong>To keep financial records and meet other legal duties:</strong> needed to comply with the law.</li>
</ul>
<p>We email you about your account, such as approval decisions, purchases and security changes. We do not sell your information. Application decisions are made by our team, not by an automated system.</p>

<h2>3. Who receives it</h2>
<ul>
    <li><strong>Stripe</strong>, to take payments and make refunds.</li>
    <li><strong>Our hosting and email providers</strong>, who store or deliver information on our behalf.</li>
    <li><strong>Google and Unsplash</strong>, which supply the fonts, map and some pictures on our pages. Your browser contacts them directly, so they receive your IP address and browser details.</li>
    @if(setting('integrations.tawkto_script'))
        <li><strong>Tawk.to</strong>, which provides our live chat. It receives your messages and technical details, and may set its own cookies.</li>
    @endif
    <li><strong>Authorities, regulators or professional advisers</strong>, where the law requires it or we need to protect legal rights.</li>
</ul>
<p>Some of these companies may handle information outside the UK. Where that happens, UK data protection law requires suitable safeguards to be in place.</p>

<h2>4. How long we keep it</h2>
<ul>
    <li><strong>Accounts and documents:</strong> while your account is open. If you delete your account, we remove your profile, subscription records and uploaded documents from the website.</li>
    <li><strong>Unfinished registrations:</strong> if you start registering but do not complete payment, your details and documents are normally deleted within about three days.</li>
    <li><strong>Contact messages:</strong> for as long as we need them to deal with your enquiry and keep a reasonable record of it.</li>
    <li><strong>Payment records:</strong> Stripe, and our own accounts, may need to keep these for longer to meet tax and other legal duties.</li>
</ul>
<p>Copies may remain in backups for a limited time before they are replaced.</p>

<h2>5. How we protect it</h2>
<p>Uploaded documents are kept in private storage and can only be opened by you and our authorised team. We limit repeated login attempts and offer two-factor authentication. No website can be completely secure, so please use a strong password that you do not use elsewhere.</p>

<h2>6. Cookies</h2>
<p>We use cookies that are needed for the website to work: one keeps your visit or login active, one protects forms from misuse, and one remembers you if you choose "Remember me". We do not set advertising cookies. The embedded Google map on our contact page may set cookies of its own.</p>

<h2>7. Your rights</h2>
<p>Under UK data protection law you can ask us to:</p>
<ul>
    <li>give you a copy of your information;</li>
    <li>correct anything that is wrong;</li>
    <li>delete your information, or limit how we use it;</li>
    <li>stop using it where we rely on our legitimate interests; or</li>
    <li>provide it in a format you can take elsewhere.</li>
</ul>
<p>You can update your details or delete your account in your dashboard. For anything else, email <a href="mailto:{{ $email }}">{{ $email }}</a>. We normally reply within one month and may need to confirm who you are.</p>

<h2>8. Complaints</h2>
<p>Please contact us first so we can try to put things right. You can also complain to the Information Commissioner's Office (ICO) at <a href="https://ico.org.uk/make-a-complaint/" rel="noopener" target="_blank">ico.org.uk</a>.</p>

<h2>9. Children</h2>
<p>Our services are for people aged 18 and over. We do not knowingly collect information from children.</p>

<h2>10. Changes to this policy</h2>
<p>We may update this policy. The date at the top shows the latest version, and we will tell account holders about significant changes.</p>
