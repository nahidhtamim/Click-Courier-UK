@extends('emails.layout')
@section('content')
    <h2 style="margin: 0 0 16px 0; color: #0f172a; font-size: 20px; font-weight: 700;">Subscription Payment Confirmed</h2>
    <p style="margin: 0 0 16px 0; color: #475569; font-size: 14px; line-height: 1.6;">Hi {{ $user->first_name }},</p>
    <p style="margin: 0 0 16px 0; color: #475569; font-size: 14px; line-height: 1.6;">Your subscription payment has been successfully processed. Here are your subscription details.</p>

    <div style="margin: 0 0 24px 0; padding: 16px; background-color: #f0fdf4; border-left: 4px solid #10b981; border-radius: 4px;">
        <h3 style="margin: 0 0 12px 0; color: #0f172a; font-size: 16px; font-weight: 600;">Plan Details</h3>
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td style="padding: 6px 0; color: #475569; font-size: 14px;">Plan</td>
                <td style="padding: 6px 0; color: #0f172a; font-size: 14px; font-weight: 600; text-align: right;">{{ $plan->name }}</td>
            </tr>
            <tr>
                <td style="padding: 6px 0; color: #475569; font-size: 14px; border-top: 1px solid #d1fae5;">Duration</td>
                <td style="padding: 6px 0; color: #0f172a; font-size: 14px; font-weight: 600; text-align: right; border-top: 1px solid #d1fae5;">{{ $plan->duration_months }} {{ Str::plural('month', $plan->duration_months) }}</td>
            </tr>
            <tr>
                <td style="padding: 6px 0; color: #475569; font-size: 14px; border-top: 1px solid #d1fae5;">Amount Paid</td>
                <td style="padding: 6px 0; color: #0f172a; font-size: 14px; font-weight: 600; text-align: right; border-top: 1px solid #d1fae5;">&pound;{{ number_format($subscription->amount_paid, 2) }}</td>
            </tr>
        </table>
    </div>

    <div style="margin: 0 0 24px 0; padding: 16px; background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 4px;">
        <h3 style="margin: 0 0 12px 0; color: #0f172a; font-size: 16px; font-weight: 600;">Subscription Period</h3>
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td style="padding: 6px 0; color: #475569; font-size: 14px;">Start Date</td>
                <td style="padding: 6px 0; color: #0f172a; font-size: 14px; font-weight: 600; text-align: right;">{{ \Carbon\Carbon::parse($subscription->starts_at)->format('d M Y') }}</td>
            </tr>
            <tr>
                <td style="padding: 6px 0; color: #475569; font-size: 14px; border-top: 1px solid #e2e8f0;">End Date</td>
                <td style="padding: 6px 0; color: #0f172a; font-size: 14px; font-weight: 600; text-align: right; border-top: 1px solid #e2e8f0;">{{ \Carbon\Carbon::parse($subscription->ends_at)->format('d M Y') }}</td>
            </tr>
        </table>
    </div>

    <p style="margin: 0 0 16px 0; color: #475569; font-size: 14px; line-height: 1.6;">You can view and manage your subscription from your account dashboard at any time.</p>
    <p style="margin: 0; color: #475569; font-size: 14px; line-height: 1.6;">Thank you for your purchase,<br><span style="color: #0f172a; font-weight: 600;">The Click Courier Team</span></p>
@endsection
