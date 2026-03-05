@extends('emails.layout')
@section('content')
    <h2 style="margin: 0 0 16px 0; color: #0f172a; font-size: 20px; font-weight: 700;">Account Deleted</h2>
    <p style="margin: 0 0 16px 0; color: #475569; font-size: 14px; line-height: 1.6;">Hi {{ $userName }},</p>
    <p style="margin: 0 0 16px 0; color: #475569; font-size: 14px; line-height: 1.6;">This email confirms that your Click Courier account associated with <span style="font-weight: 600; color: #0f172a;">{{ $userEmail }}</span> has been permanently deleted.</p>

    <div style="margin: 0 0 24px 0; padding: 16px; background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 4px;">
        <h3 style="margin: 0 0 12px 0; color: #0f172a; font-size: 16px; font-weight: 600;">What This Means</h3>
        <ul style="margin: 0; padding: 0 0 0 20px; color: #475569; font-size: 14px; line-height: 1.8;">
            <li>Your profile and personal data have been removed from our system.</li>
            <li>Any active subscriptions have been cancelled.</li>
            <li>You will no longer receive emails from us.</li>
            <li>This action cannot be undone.</li>
        </ul>
    </div>

    <p style="margin: 0 0 16px 0; color: #475569; font-size: 14px; line-height: 1.6;">We're sorry to see you go. If you ever wish to use Click Courier again in the future, you're welcome to create a new account at any time.</p>
    <p style="margin: 0 0 16px 0; color: #475569; font-size: 14px; line-height: 1.6;">If you have any remaining questions or concerns, please reach out to us at <a href="mailto:{{ setting('company.email', 'info@clickcourier.co.uk') }}" style="color: #10b981; text-decoration: underline;">{{ setting('company.email', 'info@clickcourier.co.uk') }}</a>.</p>
    <p style="margin: 0; color: #475569; font-size: 14px; line-height: 1.6;">All the best,<br><span style="color: #0f172a; font-weight: 600;">The Click Courier Team</span></p>
@endsection
