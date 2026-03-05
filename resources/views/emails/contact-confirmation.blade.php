@extends('emails.layout')
@section('content')
    <h2 style="margin: 0 0 16px 0; color: #0f172a; font-size: 20px; font-weight: 700;">We've Received Your Message</h2>
    <p style="margin: 0 0 16px 0; color: #475569; font-size: 14px; line-height: 1.6;">Hi {{ $submission->first_name }},</p>
    <p style="margin: 0 0 16px 0; color: #475569; font-size: 14px; line-height: 1.6;">Thank you for reaching out to us. We have received your message and our team will review it shortly.</p>

    <div style="margin: 0 0 24px 0; padding: 16px; background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 4px;">
        <p style="margin: 0 0 4px 0; color: #0f172a; font-size: 14px; font-weight: 600;">Your Message</p>
        <p style="margin: 0; color: #475569; font-size: 14px; line-height: 1.6;">{{ $submission->message }}</p>
    </div>

    <p style="margin: 0 0 16px 0; color: #475569; font-size: 14px; line-height: 1.6;">We typically respond within 24-48 business hours. If your matter is urgent, please don't hesitate to call us directly.</p>
    <p style="margin: 0; color: #475569; font-size: 14px; line-height: 1.6;">Thank you for your patience,<br><span style="color: #0f172a; font-weight: 600;">The Click Courier Team</span></p>
@endsection
