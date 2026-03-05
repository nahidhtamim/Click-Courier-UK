@extends('emails.layout')
@section('content')
    <h2 style="margin: 0 0 16px 0; color: #0f172a; font-size: 20px; font-weight: 700;">Driver Application Update</h2>
    <p style="margin: 0 0 16px 0; color: #475569; font-size: 14px; line-height: 1.6;">Hi {{ $user->first_name }},</p>
    <p style="margin: 0 0 16px 0; color: #475569; font-size: 14px; line-height: 1.6;">Thank you for your interest in becoming a driver with Click Courier. After careful review of your application, we regret to inform you that we are unable to approve your driver account at this time.</p>

    <div style="margin: 0 0 24px 0; padding: 16px; background-color: #fef2f2; border-left: 4px solid #ef4444; border-radius: 4px;">
        <p style="margin: 0 0 4px 0; color: #0f172a; font-size: 14px; font-weight: 600;">Reason</p>
        <p style="margin: 0; color: #475569; font-size: 14px; line-height: 1.6;">{{ $reason }}</p>
    </div>

    @if($refundMessage)
        <div style="margin: 0 0 24px 0; padding: 16px; background-color: #f0fdf4; border-left: 4px solid #10b981; border-radius: 4px;">
            <p style="margin: 0 0 4px 0; color: #0f172a; font-size: 14px; font-weight: 600;">Refund Information</p>
            <p style="margin: 0; color: #475569; font-size: 14px; line-height: 1.6;">{{ $refundMessage }}</p>
        </div>
    @endif

    <p style="margin: 0 0 16px 0; color: #475569; font-size: 14px; line-height: 1.6;">If you believe this decision was made in error or if you have additional information that may support your application, please don't hesitate to contact our support team.</p>
    <p style="margin: 0 0 16px 0; color: #475569; font-size: 14px; line-height: 1.6;">You can reach us at <a href="mailto:{{ setting('company.email', 'info@clickcourier.co.uk') }}" style="color: #10b981; text-decoration: underline;">{{ setting('company.email', 'info@clickcourier.co.uk') }}</a> for any questions or concerns.</p>
    <p style="margin: 0; color: #475569; font-size: 14px; line-height: 1.6;">Kind regards,<br><span style="color: #0f172a; font-weight: 600;">The Click Courier Team</span></p>
@endsection
