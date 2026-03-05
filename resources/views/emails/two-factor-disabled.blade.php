@extends('emails.layout')
@section('content')
    <h2 style="margin: 0 0 16px 0; color: #0f172a; font-size: 20px; font-weight: 700;">Two-Factor Authentication Disabled</h2>
    <p style="margin: 0 0 16px 0; color: #475569; font-size: 14px; line-height: 1.6;">Hi {{ $user->first_name }},</p>
    <p style="margin: 0 0 16px 0; color: #475569; font-size: 14px; line-height: 1.6;">This is a notification that two-factor authentication (2FA) has been disabled on your account.</p>

    <div style="margin: 0 0 24px 0; padding: 16px; background-color: #fffbeb; border-left: 4px solid #f59e0b; border-radius: 4px;">
        <p style="margin: 0 0 4px 0; color: #0f172a; font-size: 14px; font-weight: 600;">Security Notice</p>
        <p style="margin: 0; color: #475569; font-size: 14px; line-height: 1.6;">Your account is now less secure without two-factor authentication. We strongly recommend re-enabling 2FA to keep your account protected against unauthorized access.</p>
    </div>

    <p style="margin: 0 0 16px 0; color: #475569; font-size: 14px; line-height: 1.6;">You can re-enable two-factor authentication at any time from your account security settings.</p>

    <div style="margin: 0 0 24px 0; padding: 16px; background-color: #fef2f2; border-left: 4px solid #ef4444; border-radius: 4px;">
        <p style="margin: 0 0 4px 0; color: #0f172a; font-size: 14px; font-weight: 600;">Didn't make this change?</p>
        <p style="margin: 0; color: #475569; font-size: 14px; line-height: 1.6;">If you did not disable 2FA, your account may be compromised. Please contact our support team immediately at <a href="mailto:{{ setting('company.email', 'info@clickcourier.co.uk') }}" style="color: #10b981; text-decoration: underline;">{{ setting('company.email', 'info@clickcourier.co.uk') }}</a>.</p>
    </div>

    <p style="margin: 0; color: #475569; font-size: 14px; line-height: 1.6;">Stay safe,<br><span style="color: #0f172a; font-weight: 600;">The Click Courier Team</span></p>
@endsection
