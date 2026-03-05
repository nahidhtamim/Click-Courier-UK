@extends('emails.layout')
@section('content')
    <h2 style="margin: 0 0 16px 0; color: #0f172a; font-size: 20px; font-weight: 700;">Your Driver Application Has Been Approved!</h2>
    <p style="margin: 0 0 16px 0; color: #475569; font-size: 14px; line-height: 1.6;">Hi {{ $user->first_name }},</p>
    <p style="margin: 0 0 16px 0; color: #475569; font-size: 14px; line-height: 1.6;">Congratulations! We're pleased to inform you that your driver application has been reviewed and <span style="color: #10b981; font-weight: 600;">approved</span>.</p>

    <div style="margin: 0 0 24px 0; padding: 16px; background-color: #f0fdf4; border-left: 4px solid #10b981; border-radius: 4px;">
        <p style="margin: 0; color: #0f172a; font-size: 14px; line-height: 1.6; font-weight: 600;">You are now an active driver on the Click Courier platform and can start accepting delivery requests immediately.</p>
    </div>

    <h3 style="margin: 0 0 12px 0; color: #0f172a; font-size: 16px; font-weight: 600;">Getting Started</h3>
    <ul style="margin: 0 0 24px 0; padding: 0 0 0 20px; color: #475569; font-size: 14px; line-height: 1.8;">
        <li>Log in to your account to access the driver dashboard.</li>
        <li>Set your availability and preferred delivery areas.</li>
        <li>Start accepting delivery requests as they come in.</li>
        <li>Track your earnings and performance from the dashboard.</li>
    </ul>

    <p style="margin: 0 0 16px 0; color: #475569; font-size: 14px; line-height: 1.6;">We're excited to have you on board. If you need any assistance getting started, our support team is always here to help.</p>
    <p style="margin: 0; color: #475569; font-size: 14px; line-height: 1.6;">Best of luck,<br><span style="color: #0f172a; font-weight: 600;">The Click Courier Team</span></p>
@endsection
