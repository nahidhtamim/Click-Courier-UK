@extends('emails.layout')
@section('content')
    <h2 style="margin: 0 0 16px 0; color: #0f172a; font-size: 20px; font-weight: 700;">Welcome to Click Courier!</h2>
    <p style="margin: 0 0 16px 0; color: #475569; font-size: 14px; line-height: 1.6;">Hi {{ $user->first_name }},</p>
    <p style="margin: 0 0 16px 0; color: #475569; font-size: 14px; line-height: 1.6;">Thank you for joining Click Courier! Your account has been successfully created and you're all set to get started.</p>

    <div style="margin: 0 0 24px 0; padding: 16px; background-color: #f0fdf4; border-left: 4px solid #10b981; border-radius: 4px;">
        <h3 style="margin: 0 0 12px 0; color: #0f172a; font-size: 16px; font-weight: 600;">Your Plan Details</h3>
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td style="padding: 4px 0; color: #475569; font-size: 14px;">Plan</td>
                <td style="padding: 4px 0; color: #0f172a; font-size: 14px; font-weight: 600; text-align: right;">{{ $plan->name }}</td>
            </tr>
            <tr>
                <td style="padding: 4px 0; color: #475569; font-size: 14px;">Price</td>
                <td style="padding: 4px 0; color: #0f172a; font-size: 14px; font-weight: 600; text-align: right;">&pound;{{ number_format($plan->price, 2) }}</td>
            </tr>
            <tr>
                <td style="padding: 4px 0; color: #475569; font-size: 14px;">Duration</td>
                <td style="padding: 4px 0; color: #0f172a; font-size: 14px; font-weight: 600; text-align: right;">{{ $plan->duration_months }} {{ Str::plural('month', $plan->duration_months) }}</td>
            </tr>
        </table>
    </div>

    <h3 style="margin: 0 0 12px 0; color: #0f172a; font-size: 16px; font-weight: 600;">What to Expect Next</h3>
    <ul style="margin: 0 0 24px 0; padding: 0 0 0 20px; color: #475569; font-size: 14px; line-height: 1.8;">
        <li>Your account is now active and ready to use.</li>
        <li>Explore the dashboard to manage your deliveries.</li>
        <li>Set up your profile and preferences.</li>
        <li>Start scheduling your first courier pickup.</li>
    </ul>

    <p style="margin: 0 0 16px 0; color: #475569; font-size: 14px; line-height: 1.6;">If you have any questions, feel free to reach out to our support team at any time. We're here to help!</p>
    <p style="margin: 0; color: #475569; font-size: 14px; line-height: 1.6;">Welcome aboard,<br><span style="color: #0f172a; font-weight: 600;">The Click Courier Team</span></p>
@endsection
