@extends('emails.layout')
@section('content')
    <h2 style="margin: 0 0 16px 0; color: #0f172a; font-size: 20px; font-weight: 700;">Password Changed Successfully</h2>
    <p style="margin: 0 0 16px 0; color: #475569; font-size: 14px; line-height: 1.6;">Hi {{ $user->first_name }},</p>
    <p style="margin: 0 0 16px 0; color: #475569; font-size: 14px; line-height: 1.6;">This is a security notification to let you know that your account password was recently changed.</p>

    <div style="margin: 0 0 24px 0; padding: 16px; background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 4px;">
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td style="padding: 4px 0; color: #475569; font-size: 14px;">Account</td>
                <td style="padding: 4px 0; color: #0f172a; font-size: 14px; font-weight: 600; text-align: right;">{{ $user->email }}</td>
            </tr>
            <tr>
                <td style="padding: 4px 0; color: #475569; font-size: 14px; border-top: 1px solid #e2e8f0;">Date</td>
                <td style="padding: 4px 0; color: #0f172a; font-size: 14px; font-weight: 600; text-align: right; border-top: 1px solid #e2e8f0;">{{ now()->format('d M Y, H:i') }}</td>
            </tr>
        </table>
    </div>

    <div style="margin: 0 0 24px 0; padding: 16px; background-color: #fef2f2; border-left: 4px solid #ef4444; border-radius: 4px;">
        <p style="margin: 0 0 4px 0; color: #0f172a; font-size: 14px; font-weight: 600;">Didn't make this change?</p>
        <p style="margin: 0; color: #475569; font-size: 14px; line-height: 1.6;">If you did not change your password, your account may have been compromised. Please contact our support team immediately at <a href="mailto:{{ setting('company.email', 'info@clickcourier.co.uk') }}" style="color: #10b981; text-decoration: underline;">{{ setting('company.email', 'info@clickcourier.co.uk') }}</a> to secure your account.</p>
    </div>

    <p style="margin: 0; color: #475569; font-size: 14px; line-height: 1.6;">Stay safe,<br><span style="color: #0f172a; font-weight: 600;">The Click Courier Team</span></p>
@endsection
