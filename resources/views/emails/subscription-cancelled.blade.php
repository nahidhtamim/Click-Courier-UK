@extends('emails.layout')
@section('content')
    <h2 style="margin: 0 0 16px 0; color: #0f172a; font-size: 20px; font-weight: 700;">Subscription Cancelled</h2>
    <p style="margin: 0 0 16px 0; color: #475569; font-size: 14px; line-height: 1.6;">Hi {{ $user->first_name }},</p>
    <p style="margin: 0 0 16px 0; color: #475569; font-size: 14px; line-height: 1.6;">This is to confirm that your subscription has been successfully cancelled as requested.</p>

    <div style="margin: 0 0 24px 0; padding: 16px; background-color: #fffbeb; border-left: 4px solid #f59e0b; border-radius: 4px;">
        <p style="margin: 0 0 4px 0; color: #0f172a; font-size: 14px; font-weight: 600;">Important</p>
        <p style="margin: 0; color: #475569; font-size: 14px; line-height: 1.6;">You will continue to have access to your <span style="font-weight: 600;">{{ $subscription->plan->name }}</span> plan until <span style="font-weight: 600;">{{ \Carbon\Carbon::parse($subscription->ends_at)->format('d M Y') }}</span>. After this date, your account will revert to the free tier.</p>
    </div>

    <p style="margin: 0 0 16px 0; color: #475569; font-size: 14px; line-height: 1.6;">If you change your mind, you can resubscribe at any time from your account dashboard before your current subscription period ends.</p>
    <p style="margin: 0 0 16px 0; color: #475569; font-size: 14px; line-height: 1.6;">We're sorry to see you go. If there's anything we could have done better, we'd love to hear your feedback.</p>
    <p style="margin: 0; color: #475569; font-size: 14px; line-height: 1.6;">Best regards,<br><span style="color: #0f172a; font-weight: 600;">The Click Courier Team</span></p>
@endsection
