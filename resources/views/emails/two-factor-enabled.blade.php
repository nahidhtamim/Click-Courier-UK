@extends('emails.layout')
@section('content')
    <h2 style="margin: 0 0 16px 0; color: #0f172a; font-size: 20px; font-weight: 700;">Two-Factor Authentication Enabled</h2>
    <p style="margin: 0 0 16px 0; color: #475569; font-size: 14px; line-height: 1.6;">Hi {{ $user->first_name }},</p>
    <p style="margin: 0 0 16px 0; color: #475569; font-size: 14px; line-height: 1.6;">This is a confirmation that two-factor authentication (2FA) has been successfully enabled on your account.</p>

    <div style="margin: 0 0 24px 0; padding: 16px; background-color: #f0fdf4; border-left: 4px solid #10b981; border-radius: 4px;">
        <p style="margin: 0 0 4px 0; color: #0f172a; font-size: 14px; font-weight: 600;">Security Improved</p>
        <p style="margin: 0; color: #475569; font-size: 14px; line-height: 1.6;">Your account is now protected with an additional layer of security. Each time you log in, you will be required to enter a verification code in addition to your password.</p>
    </div>

    <h3 style="margin: 0 0 12px 0; color: #0f172a; font-size: 16px; font-weight: 600;">Important Reminders</h3>
    <ul style="margin: 0 0 24px 0; padding: 0 0 0 20px; color: #475569; font-size: 14px; line-height: 1.8;">
        <li>Keep your recovery codes in a safe place.</li>
        <li>Do not share your authentication codes with anyone.</li>
        <li>Ensure your authenticator app is backed up.</li>
    </ul>

    <p style="margin: 0 0 16px 0; color: #475569; font-size: 14px; line-height: 1.6;">If you did not enable 2FA, please contact our support team immediately at <a href="mailto:{{ setting('company.email', 'info@clickcourier.co.uk') }}" style="color: #10b981; text-decoration: underline;">{{ setting('company.email', 'info@clickcourier.co.uk') }}</a>.</p>
    <p style="margin: 0; color: #475569; font-size: 14px; line-height: 1.6;">Stay secure,<br><span style="color: #0f172a; font-weight: 600;">The Click Courier Team</span></p>
@endsection
